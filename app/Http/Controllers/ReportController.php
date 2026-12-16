<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;
use App\Models\Report;
use App\Models\Status;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ReportController extends Controller
{

    public function index(Request $request)
    {
        $sort = $request->input('sort');

        if ($sort != 'asc' && $sort != 'desc') {
            $sort = 'desc';
        }

        $status = $request->input('status');

        $request->validate([
            'status' => 'nullable|exists:statuses,id'
        ]);

        $reports = Report::where('user_id', Auth::user()->id);

        if ($status) {
            $reports->where('status_id', $status);
        }

        $reports = $reports
            ->orderBy('created_at', $sort)
            ->paginate(3);

        $statuses = Status::all();

        return view('report.index', compact('reports', 'statuses', 'sort', 'status'));
    }

    public function destroy(Report $report)
    {
        if (Auth::user()->id != $report->user_id) {
            abort(403, 'У вас нет прав на удаление этой записи');
        }

        $report->delete();

        return redirect()
            ->back()
            ->with('success', 'Заявка успешно удалена!');
    }

    public function create()
    {
        return view('report.create');
    }

    public function store(Request $request, Report $report)
    {
        $request->validate([
            'number' => 'required|string',
            'description' => 'required|string',
            'path_img' => 'nullable|image|mimes:jpg,png,jpeg,gif,webp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('path_img')) {
            $imageFile = $request->file('path_img');
            $img = Image::decode($imageFile);
            $img->scaleDown(400);
            $encoded = $img->encode(new WebpEncoder(80));
            $imagePath = 'reports/' . time() . '_' . uniqid() . '.webp';
            Storage::disk('public')->put($imagePath, $encoded->toString());
        }

        Report::create([
            'number' => $request->number,
            'description' => $request->description,
            'status_id' => 1,
            'path_img' => $imagePath,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('reports')
            ->with('success', 'Заявка на автомобиль успешно создана!');
    }



    public function edit(Report $report)
    {
        if (Auth::user()->id != $report->user_id) {
            abort(403, 'У вас нет прав на редактирование этой записи');
        }

        return view('report.edit', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        if (Auth::user()->id != $report->user_id) {
            abort(403, 'У вас нет прав на изменение этой записи');
        }

        $data = $request->validate([
            'number' => 'required|string',
            'description' => 'required|string',
            'path_img' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        if ($request->hasFile('path_img')) {
            // Удаляем старый файл, если он был (опционально)
            if ($report->path_img) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($report->path_img);
            }

            $imageFile = $request->file('path_img');
            $img = \Intervention\Image\Laravel\Facades\Image::decode($imageFile);
            $img->scaleDown(400);
            $encoded = $img->encode(new \Intervention\Image\Encoders\WebpEncoder(80));

            $imagePath = 'reports/' . time() . '_' . uniqid() . '.webp';
            \Illuminate\Support\Facades\Storage::disk('public')->put($imagePath, $encoded->toString());

            $data['path_img'] = $imagePath;
        } else {
            unset($data['path_img']);
        }

        $report->update($data);

        return redirect()
            ->route('reports')
            ->with('success', 'Изменения заявки успешно сохранены!');
    }



    public function statusUpdate(Request $request, Report $report){
        $request -> validate([
            'status_id' => 'required|exists:statuses,id',
        ]);
        $report->update($request->only(['status_id']));
        return redirect()
            ->back()
            ->with('success', 'Статус заявки успешно изменён!');
    }
}