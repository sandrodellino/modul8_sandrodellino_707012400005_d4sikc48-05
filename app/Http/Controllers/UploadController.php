<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        // Simpan file
        $path = $request->file('file')->store('uploads', 'public');

        // Simpan database
        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id'  => auth()->id(), // hubungkan ke user login
        ]);

        return back()->with('success', 'File berhasil diupload!');
    }

    public function edit(Upload $upload)
    {
        // hanya owner atau admin
        if ($upload->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak mengedit file ini.');
        }

        return view('edit', compact('upload'));
    }

    public function update(Request $request, Upload $upload)
    {
        // hanya owner atau admin
        if ($upload->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak mengupdate file ini.');
        }

        $request->validate([
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        // jika user mengganti file
        if ($request->hasFile('file')) {
            // hapus file lama
            \Storage::delete('public/' . $upload->filepath);

            // simpan file baru
            $newPath = $request->file('file')->store('uploads', 'public');

            $upload->update([
                'filename' => $request->file('file')->getClientOriginalName(),
                'filepath' => $newPath,
            ]);
        } else {
            // bisa update metadata lain jika ada (tidak ada di model saat ini)
        }

        return redirect()->route('dashboard')->with('success', 'File berhasil diperbarui!');
    }

    public function destroy(Upload $upload)
    {
        // Hanya pemilik file atau admin yang boleh hapus
        if ($upload->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        \Storage::delete('public/' . $upload->filepath);
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }
}
