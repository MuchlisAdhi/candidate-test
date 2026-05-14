<?php

namespace App\Services;

use App\Models\Supplier;
use App\Repositories\Contracts\LayerRepositoryInterface;
use App\Repositories\Contracts\LayupRepositoryInterface;
use Illuminate\Support\Facades\DB;

class SupplierImportService
{
    public function __construct(
        private readonly LayupRepositoryInterface $layupRepository,
        private readonly LayerRepositoryInterface $layerRepository,
        private readonly ConflictResolutionService $conflictResolutionService,
    ) {
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function preview(Supplier $supplier, array $payload): array
    {
        $conflicts = $this->conflictResolutionService->detectConflicts($supplier, $payload);

        return [
            'conflicts' => $conflicts,
            'conflict_count' => count($conflicts),
            'layup_count' => count($payload['layups'] ?? []),
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, string>  $manualResolutions
     * @return array<string, mixed>
     */
    public function import(
        Supplier $supplier,
        array $payload,
        string $strategy = 'skip_conflicts',
        array $manualResolutions = [],
        bool $dryRun = false,
    ): array {
        $preview = $this->preview($supplier, $payload);

        if ($dryRun) {
            return [
                'status' => 'dry_run',
                ...$preview,
            ];
        }

        if ($strategy === 'reject_entire_import' && $preview['conflict_count'] > 0) {
            return [
                'status' => 'rejected',
                ...$preview,
            ];
        }

        if ($strategy === 'manual' && $preview['conflict_count'] > count($manualResolutions)) {
            return [
                'status' => 'requires_resolution',
                ...$preview,
            ];
        }

        $result = DB::transaction(function () use ($supplier, $payload, $strategy, $manualResolutions) {
            $summary = [
                'layups_created' => 0,
                'layups_updated' => 0,
                'layers_created' => 0,
                'layers_updated' => 0,
                'layers_skipped' => 0,
            ];

            foreach (($payload['layups'] ?? []) as $layupData) {
                $layupName = (string) ($layupData['name'] ?? '');
                if ($layupName === '') {
                    continue;
                }

                $existingLayup = $this->layupRepository->findBySupplierAndName($supplier, $layupName);

                if (! $existingLayup) {
                    $layup = $this->layupRepository->createForSupplier($supplier, $this->sanitizeLayupData($layupData));
                    $summary['layups_created']++;
                } elseif ($strategy === 'duplicate_layup') {
                    $duplicateName = $this->layupRepository->nextDuplicateName($supplier, $layupName);
                    $layupPayload = $this->sanitizeLayupData($layupData);
                    $layupPayload['name'] = $duplicateName;
                    $layup = $this->layupRepository->createForSupplier($supplier, $layupPayload);
                    $summary['layups_created']++;
                } else {
                    $layup = $this->layupRepository->update($existingLayup, $this->sanitizeLayupData($layupData));
                    $summary['layups_updated']++;
                }

                $layup->loadMissing('layers');

                foreach (($layupData['layers'] ?? []) as $layerData) {
                    $order = (int) ($layerData['layer_order'] ?? 0);
                    if ($order < 1) {
                        continue;
                    }

                    $existingLayer = $this->layerRepository->findByLayupAndOrder($layup, $order);

                    if (! $existingLayer) {
                        $this->layerRepository->createForLayup($layup, $this->sanitizeLayerData($layerData));
                        $summary['layers_created']++;
                        continue;
                    }

                    $hasConflict = $this->hasLayerConflict($existingLayer->toArray(), $layerData);
                    if (! $hasConflict) {
                        $this->layerRepository->update($existingLayer, $this->sanitizeLayerData($layerData));
                        $summary['layers_updated']++;
                        continue;
                    }

                    $decision = $this->resolveDecision($strategy, $manualResolutions, $layupData, $layerData);
                    if ($decision === 'keep_existing') {
                        $summary['layers_skipped']++;
                        continue;
                    }

                    $this->layerRepository->update($existingLayer, $this->sanitizeLayerData($layerData));
                    $summary['layers_updated']++;
                }
            }

            return $summary;
        });

        return [
            'status' => 'imported',
            ...$preview,
            ...$result,
        ];
    }

    /**
     * @param  array<string, mixed>  $layupData
     * @return array<string, mixed>
     */
    private function sanitizeLayupData(array $layupData): array
    {
        return [
            'code' => $layupData['code'] ?? null,
            'name' => $layupData['name'] ?? null,
            'description' => $layupData['description'] ?? null,
            'thickness' => $layupData['thickness'] ?? null,
            'ply_count' => $layupData['ply_count'] ?? null,
            'species_grade' => $layupData['species_grade'] ?? null,
            'revision' => $layupData['revision'] ?? null,
            'status' => $layupData['status'] ?? 'active',
        ];
    }

    /**
     * @param  array<string, mixed>  $layerData
     * @return array<string, mixed>
     */
    private function sanitizeLayerData(array $layerData): array
    {
        return [
            'layer_order' => (int) ($layerData['layer_order'] ?? 0),
            'thickness' => $layerData['thickness'] ?? 0,
            'width' => $layerData['width'] ?? null,
            'angle' => (int) ($layerData['angle'] ?? 0),
            'grade' => $layerData['grade'] ?? null,
            'species' => $layerData['species'] ?? null,
        ];
    }

    /**
     * @param  array<string, mixed>  $existingLayer
     * @param  array<string, mixed>  $incomingLayer
     */
    private function hasLayerConflict(array $existingLayer, array $incomingLayer): bool
    {
        return (string) ($existingLayer['thickness'] ?? null) !== (string) ($incomingLayer['thickness'] ?? null)
            || (string) ($existingLayer['width'] ?? null) !== (string) ($incomingLayer['width'] ?? null)
            || (string) ($existingLayer['angle'] ?? null) !== (string) ($incomingLayer['angle'] ?? null);
    }

    /**
     * @param  array<string, string>  $manualResolutions
     * @param  array<string, mixed>  $layupData
     * @param  array<string, mixed>  $layerData
     */
    private function resolveDecision(string $strategy, array $manualResolutions, array $layupData, array $layerData): string
    {
        return match ($strategy) {
            'overwrite_existing' => 'accept_incoming',
            'skip_conflicts' => 'keep_existing',
            'manual' => $manualResolutions[sprintf('%s::%d', $layupData['name'], (int) $layerData['layer_order'])] ?? 'keep_existing',
            default => 'keep_existing',
        };
    }
}
