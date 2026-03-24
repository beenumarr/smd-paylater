<?php

namespace App\Support;

use App\Models\School;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TeacherJsonStore
{
    private static ?array $schoolMap = null;

    public static function all(?string $search = null): Collection
    {
        $rows = collect(self::readRows())
            ->map(fn(array $row) => self::toTeacherObject($row));

        if ($search !== null && $search !== '') {
            $term = mb_strtolower(trim($search));
            $rows = $rows->filter(function ($teacher) use ($term) {
                return str_contains(mb_strtolower((string) $teacher->name), $term)
                    || str_contains(mb_strtolower((string) ($teacher->staff_id ?? '')), $term)
                    || str_contains(mb_strtolower((string) ($teacher->email ?? '')), $term);
            });
        }

        return $rows->sortBy('name')->values();
    }

    public static function paginate(int $perPage = 20, ?string $search = null, ?int $page = null): LengthAwarePaginator
    {
        $collection = self::all($search);
        $page = $page ?: LengthAwarePaginator::resolveCurrentPage();
        $total = $collection->count();
        $items = $collection->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
    }

    public static function count(): int
    {
        return count(self::readRows());
    }

    public static function find(?int $id): ?object
    {
        if (!$id) {
            return null;
        }

        foreach (self::readRows() as $row) {
            if ((int) ($row['id'] ?? 0) === $id) {
                return self::toTeacherObject($row);
            }
        }

        return null;
    }

    public static function create(array $payload): object
    {
        $rows = self::readRows();
        $nextId = collect($rows)->max(fn($row) => (int) ($row['id'] ?? 0)) + 1;
        $now = now()->toIso8601String();

        $row = self::normalizePayload($payload);
        $row['id'] = $nextId;
        $row['created_at'] = $now;
        $row['updated_at'] = $now;

        $rows[] = $row;
        self::writeRows($rows);

        return self::toTeacherObject($row);
    }

    public static function update(int $id, array $payload): ?object
    {
        $rows = self::readRows();

        foreach ($rows as $idx => $row) {
            if ((int) ($row['id'] ?? 0) !== $id) {
                continue;
            }

            $normalized = self::normalizePayload($payload);
            $normalized['id'] = $id;
            $normalized['created_at'] = $row['created_at'] ?? now()->toIso8601String();
            $normalized['updated_at'] = now()->toIso8601String();

            $rows[$idx] = $normalized;
            self::writeRows($rows);

            return self::toTeacherObject($normalized);
        }

        return null;
    }

    public static function delete(int $id): bool
    {
        $rows = self::readRows();
        $before = count($rows);

        $rows = array_values(array_filter($rows, fn($row) => (int) ($row['id'] ?? 0) !== $id));
        self::writeRows($rows);

        return count($rows) < $before;
    }

    public static function upsertByIdentity(?string $staffId, ?string $externalId, array $payload): array
    {
        $rows = self::readRows();
        $foundIndex = null;

        foreach ($rows as $idx => $row) {
            $staffMatch = $staffId && !empty($row['staff_id']) && $row['staff_id'] === $staffId;
            $externalMatch = $externalId && !empty($row['external_id']) && $row['external_id'] === $externalId;
            if ($staffMatch || $externalMatch) {
                $foundIndex = $idx;
                break;
            }
        }

        if ($foundIndex === null) {
            return [self::create($payload), true];
        }

        $existingId = (int) ($rows[$foundIndex]['id'] ?? 0);
        $updated = self::update($existingId, $payload);

        return [$updated, false];
    }

    public static function staffIdExists(string $staffId, ?int $exceptId = null): bool
    {
        $staffId = trim($staffId);
        if ($staffId === '') {
            return false;
        }

        foreach (self::readRows() as $row) {
            if ((int) ($row['id'] ?? 0) === (int) $exceptId) {
                continue;
            }
            if (($row['staff_id'] ?? null) === $staffId) {
                return true;
            }
        }

        return false;
    }

    public static function externalIdExists(string $externalId, ?int $exceptId = null): bool
    {
        $externalId = trim($externalId);
        if ($externalId === '') {
            return false;
        }

        foreach (self::readRows() as $row) {
            if ((int) ($row['id'] ?? 0) === (int) $exceptId) {
                continue;
            }
            if (($row['external_id'] ?? null) === $externalId) {
                return true;
            }
        }

        return false;
    }

    private static function normalizePayload(array $payload): array
    {
        return [
            'external_id' => self::nullableString($payload['external_id'] ?? null),
            'school_id' => isset($payload['school_id']) ? (int) $payload['school_id'] : null,
            'school_name' => self::nullableString($payload['school_name'] ?? null),
            'name' => trim((string) ($payload['name'] ?? '')),
            'staff_id' => self::nullableString($payload['staff_id'] ?? null),
            'phone' => self::nullableString($payload['phone'] ?? ($payload['phone_number'] ?? null)),
            'email' => self::nullableString($payload['email'] ?? null),
            'notes' => self::nullableString($payload['notes'] ?? null),
        ];
    }

    private static function toTeacherObject(array $row): object
    {
        $schoolId = isset($row['school_id']) ? (int) $row['school_id'] : null;
        $school = null;
        $schoolMap = self::schoolMap();
        if ($schoolId && isset($schoolMap[$schoolId])) {
            $school = $schoolMap[$schoolId];
        } elseif (!empty($row['school_name'])) {
            $school = (object) [
                'id' => null,
                'name' => (string) $row['school_name'],
            ];
        } elseif (!empty($row['station'])) {
            $school = (object) [
                'id' => null,
                'name' => (string) $row['station'],
            ];
        } elseif (!empty($row['notes'])) {
            // Backward compatibility: imported Excel station values were previously saved into notes.
            $school = (object) [
                'id' => null,
                'name' => (string) $row['notes'],
            ];
        }

        return (object) [
            'id' => (int) ($row['id'] ?? 0),
            'external_id' => $row['external_id'] ?? null,
            'school_id' => $schoolId,
            'school_name' => $row['school_name'] ?? null,
            'name' => $row['name'] ?? '',
            'staff_id' => $row['staff_id'] ?? null,
            'phone' => $row['phone'] ?? null,
            'phone_number' => $row['phone'] ?? null,
            'email' => $row['email'] ?? null,
            'notes' => $row['notes'] ?? null,
            'created_at' => !empty($row['created_at']) ? Carbon::parse($row['created_at']) : now(),
            'updated_at' => !empty($row['updated_at']) ? Carbon::parse($row['updated_at']) : now(),
            'school' => $school,
        ];
    }

    private static function readRows(): array
    {
        $path = self::path();
        if (!file_exists($path)) {
            self::writeRows([]);
        }

        $content = file_get_contents($path);
        if ($content === false || trim($content) === '') {
            return [];
        }

        $decoded = json_decode($content, true);
        if (!is_array($decoded)) {
            $decoded = [];
        }

        $rows = array_values(array_filter($decoded, fn($row) => is_array($row)));
        if (count($rows) === 0) {
            $rows = self::importFromDatabase();
            if (count($rows) > 0) {
                self::writeRows($rows);
            }
        }

        return $rows;
    }

    private static function writeRows(array $rows): void
    {
        $path = self::path();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        file_put_contents($path, json_encode(array_values($rows), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    private static function path(): string
    {
        return storage_path('app/data/teachers.json');
    }

    private static function importFromDatabase(): array
    {
        try {
            if (!DB::getSchemaBuilder()->hasTable('teachers')) {
                return [];
            }
        } catch (\Throwable $e) {
            return [];
        }

        try {
            $dbRows = DB::table('teachers')
                ->orderBy('id')
                ->get([
                    'id',
                    'external_id',
                    'school_id',
                    'name',
                    'staff_id',
                    'phone',
                    'email',
                    'notes',
                    'created_at',
                    'updated_at',
                ]);
        } catch (\Throwable $e) {
            return [];
        }

        return $dbRows->map(function ($row) {
            return [
                'id' => (int) $row->id,
                'external_id' => self::nullableString($row->external_id),
                'school_id' => $row->school_id ? (int) $row->school_id : null,
                'school_name' => null,
                'name' => (string) ($row->name ?? ''),
                'staff_id' => self::nullableString($row->staff_id),
                'phone' => self::nullableString($row->phone),
                'email' => self::nullableString($row->email),
                'notes' => self::nullableString($row->notes),
                'created_at' => $row->created_at ? Carbon::parse($row->created_at)->toIso8601String() : now()->toIso8601String(),
                'updated_at' => $row->updated_at ? Carbon::parse($row->updated_at)->toIso8601String() : now()->toIso8601String(),
            ];
        })->all();
    }

    private static function nullableString($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    private static function schoolMap(): array
    {
        if (is_array(self::$schoolMap)) {
            return self::$schoolMap;
        }

        try {
            self::$schoolMap = School::query()
                ->get(['id', 'name'])
                ->mapWithKeys(fn($school) => [
                    (int) $school->id => (object) ['id' => (int) $school->id, 'name' => $school->name],
                ])
                ->all();
        } catch (\Throwable $e) {
            self::$schoolMap = [];
        }

        return self::$schoolMap;
    }
}
