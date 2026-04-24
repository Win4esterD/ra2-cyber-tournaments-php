<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TournamentController extends Controller
{
    private $path = 'tournaments.json';

    // Вспомогательный метод: получить все данные из файла
    private function getData()
    {
        if (!Storage::exists($this->path)) {
            return [];
        }
        return json_decode(Storage::get($this->path), true);
    }

    // Вспомогательный метод: сохранить данные в файл
    private function saveData($data)
    {
        Storage::put($this->path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    // 1. READ ALL (GET /api/tournaments)
    public function index()
    {
        return response()->json($this->getData());
    }

    // 2. CREATE (POST /api/tournaments)
    public function store(Request $request)
    {
        $data = $this->getData();

        // Валидация (как в NestJS, но встроенная)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'players_limit' => 'required|integer|min:2',
        ]);

        $newTournament = [
            'id' => Str::uuid()->toString(), // Генерируем уникальный ID
            'title' => $validated['title'],
            'players_limit' => $validated['players_limit'],
            'status' => 'open'
        ];

        $data[] = $newTournament;
        $this->saveData($data);

        return response()->json($newTournament, 211);
    }

    // 3. READ ONE (GET /api/tournaments/{id})
    public function show($id)
    {
        $data = $this->getData();
        $tournament = collect($data)->firstWhere('id', $id);

        if (!$tournament) {
            return response()->json(['message' => 'Турнир не найден'], 404);
        }

        return response()->json($tournament);
    }

    // 4. UPDATE (PUT /api/tournaments/{id})
    public function update(Request $request, $id)
    {
        $data = $this->getData();
        $index = collect($data)->search(fn($item) => $item['id'] === $id);

        if ($index === false) {
            return response()->json(['message' => 'Нечего обновлять'], 404);
        }

        // Обновляем только пришедшие поля
        $data[$index] = array_merge($data[$index], $request->only(['title', 'status', 'players_limit']));
        
        $this->saveData($data);

        return response()->json($data[$index]);
    }

    // 5. DELETE (DELETE /api/tournaments/{id})
    public function destroy($id)
    {
        $data = $this->getData();
        $filtered = collect($data)->filter(fn($item) => $item['id'] !== $id)->values()->all();

        if (count($data) === count($filtered)) {
            return response()->json(['message' => 'Турнир не найден'], 404);
        }

        $this->saveData($filtered);

        return response()->json(['message' => 'Турнир удален']);
    }
}