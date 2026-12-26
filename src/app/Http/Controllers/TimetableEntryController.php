<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimetableEntry;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;

class TimetableEntryController extends Controller
{
    public function index(){
        $entries = TimetableEntry::orderBy('day')
        ->orderBy('period')
        ->get();

        return view('entries.index', [
            'entries' => $entries
        ]);
    }

    public function create()
    {
        return view('entries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day' => [
                'required',
                'integer',
                'between:1,5',
                Rule::unique('timetable_entries', 'day')
                    ->where(function (Builder $query) use ($request) {
                        $period = $request->input('period');
                        if (is_int($period) || (is_string($period) && ctype_digit($period))) {
                            $query->where('period', $period);
                        }
                    }),
            ],
            'period' => ['required', 'integer', 'between:1,6'],
            'title' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
        ], [
            'day.required' => '曜日は1～5で入力してください',
            'day.integer' => '曜日は1～5で入力してください',
            'day.between' => '曜日は1～5で入力してください',
            'day.unique' => 'その曜日・時限にはすでに授業が登録されています',
            'period.required' => '時限は1～6で入力してください。',
            'period.integer' => '時限は1～6で入力してください。',
            'period.between' => '時限は1～6で入力してください。',
            'title.required' => '授業名を入力してください',
            'title.string' => '授業名を正しく入力してください。',
            'title.max' => '授業名は255文字以内で入力してください。',
            'room.string' => '教室を正しく入力してください。',
            'room.max' => '教室は255文字以内で入力してください。',
        ]);

        TimetableEntry::create($validated);

        return redirect('/entries');
    }

    public function edit($id)
    {
        $entry = TimetableEntry::findOrFail($id);

        return view('entries.edit', [
            'entry' => $entry,
        ]);
    }

    public function update(Request $request, $id)
    {
        $entry = TimetableEntry::findOrFail($id);
        $validated = $request->validate([
            'day' => [
                'required',
                'integer',
                'between:1,5',
                Rule::unique('timetable_entries', 'day')
                    ->where(function (Builder $query) use ($request) {
                        $period = $request->input('period');
                        if (is_int($period) || (is_string($period) && ctype_digit($period))) {
                            $query->where('period', $period);
                        }
                    })
                    ->ignore($entry->id),
            ],
            'period' => ['required', 'integer', 'between:1,6'],
            'title' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
        ], [
            'day.required' => '曜日は1〜5で入力してください',
            'day.integer' => '曜日は1〜5で入力してください',
            'day.between' => '曜日は1〜5で入力してください',
            'day.unique' => 'この曜日・時限にはすでに授業が登録されています',
            'period.required' => '時限は1〜6で入力してください',
            'period.integer' => '時限は1〜6で入力してください',
            'period.between' => '時限は1〜6で入力してください',
            'title.required' => '授業名を入力してください',
            'title.string' => '授業名を正しく入力してください。',
            'title.max' => '授業名は255文字以内で入力してください。',
            'room.string' => '教室を正しく入力してください。',
            'room.max' => '教室は255文字以内で入力してください。',
        ]);
        $entry->update($validated);
        return redirect('/entries');
    }

    public function destroy($id)
    {
        $entry = TimetableEntry::findOrFail($id);

        $entry->delete();

        return redirect('/entries');
    }
}
