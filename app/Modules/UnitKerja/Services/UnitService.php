<?php

namespace App\Modules\UnitKerja\Services;

use App\Models\Unit;
use App\Modules\UnitKerja\DTOs\UnitData;
use App\Modules\UnitKerja\Repositories\UnitRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class UnitService
{
    public function __construct(private readonly UnitRepository $units) {}

    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return $this->units->paginate($filters, (int) ($filters['per_page'] ?? 10));
    }

    public function create(UnitData $data): Unit
    {
        return DB::transaction(function () use ($data): Unit {
            $unit = $this->units->create($data->attributes());
            $this->audit($unit, 'created', 'Create Unit');

            return $unit;
        });
    }

    public function update(Unit $unit, UnitData $data): Unit
    {
        return DB::transaction(function () use ($unit, $data): Unit {
            $updated = $this->units->update($unit, $data->attributes());
            $this->audit($updated, 'updated', 'Update Unit');

            return $updated;
        });
    }

    public function delete(Unit $unit): void
    {
        DB::transaction(function () use ($unit): void {
            $this->units->delete($unit);
            $this->audit($unit, 'deleted', 'Delete Unit');
        });
    }

    public function restore(int $id): Unit
    {
        return DB::transaction(function () use ($id): Unit {
            $unit = $this->units->restore($id);
            $this->audit($unit, 'restored', 'Restore Unit');

            return $unit;
        });
    }

    public function parentOptions(?int $exceptId = null): array
    {
        return $this->units->options($exceptId)
            ->map(fn (Unit $unit): array => [
                'label' => "{$unit->kode} - {$unit->nama}",
                'value' => $unit->id,
            ])
            ->all();
    }

    public function tree(): array
    {
        return $this->units->tree()->toArray();
    }

    private function audit(Unit $unit, string $event, string $message): void
    {
        activity('unit-kerja')
            ->performedOn($unit)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($message);
    }
}
