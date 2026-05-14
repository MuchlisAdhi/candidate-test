<?php

namespace App\Services;

use App\Models\Supplier;
use App\Repositories\Contracts\LayupRepositoryInterface;

class ConflictResolutionService
{
    public function __construct(
        private readonly LayupRepositoryInterface $layupRepository,
    ) {
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<int, array<string, mixed>>
     */
    public function detectConflicts(Supplier $supplier, array $payload): array
    {
        $conflicts = [];

        foreach (($payload['layups'] ?? []) as $layupData) {
            $layupName = (string) ($layupData['name'] ?? '');
            if ($layupName === '') {
                continue;
            }

            $existingLayup = $this->layupRepository->findBySupplierAndName($supplier, $layupName);
            if (! $existingLayup) {
                continue;
            }

            $existingLayup->loadMissing('layers');

            foreach (($layupData['layers'] ?? []) as $incomingLayer) {
                $order = (int) ($incomingLayer['layer_order'] ?? 0);
                if ($order < 1) {
                    continue;
                }

                $existingLayer = $existingLayup->layers->firstWhere('layer_order', $order);
                if (! $existingLayer) {
                    continue;
                }

                $diffFields = $this->diffLayerFields($existingLayer->toArray(), $incomingLayer);

                if ($diffFields === []) {
                    continue;
                }

                $conflicts[] = [
                    'key' => sprintf('%s::%d', $layupName, $order),
                    'layup_name' => $layupName,
                    'layer_order' => $order,
                    'existing' => [
                        'thickness' => (float) $existingLayer->thickness,
                        'width' => $existingLayer->width !== null ? (float) $existingLayer->width : null,
                        'angle' => (int) $existingLayer->angle,
                        'grade' => $existingLayer->grade,
                        'species' => $existingLayer->species,
                    ],
                    'incoming' => [
                        'thickness' => isset($incomingLayer['thickness']) ? (float) $incomingLayer['thickness'] : null,
                        'width' => isset($incomingLayer['width']) ? (float) $incomingLayer['width'] : null,
                        'angle' => isset($incomingLayer['angle']) ? (int) $incomingLayer['angle'] : null,
                        'grade' => $incomingLayer['grade'] ?? null,
                        'species' => $incomingLayer['species'] ?? null,
                    ],
                    'differing_fields' => $diffFields,
                ];
            }
        }

        return $conflicts;
    }

    /**
     * @param  array<string, mixed>  $existing
     * @param  array<string, mixed>  $incoming
     * @return array<int, string>
     */
    private function diffLayerFields(array $existing, array $incoming): array
    {
        $fields = ['thickness', 'width', 'angle'];
        $diff = [];

        foreach ($fields as $field) {
            $existingValue = $existing[$field] ?? null;
            $incomingValue = $incoming[$field] ?? null;

            if ((string) $existingValue !== (string) $incomingValue) {
                $diff[] = $field;
            }
        }

        return $diff;
    }
}
