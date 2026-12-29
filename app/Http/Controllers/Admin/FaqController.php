<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $query = Faq::query();
        if ($request->search) {
            $query->where('pertanyaan', 'like', '%'.$request->search.'%');
        }

        return view('admin.faq.index', ['faqs' => $query->latest()->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.faq.form', ['faq' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pertanyaan' => 'required|string',
            'jawaban' => 'required|string',
        ], ['pertanyaan.required' => 'Pertanyaan wajib diisi.', 'jawaban.required' => 'Jawaban wajib diisi.']);
        $data['admin_id'] = session('admin_id');
        Faq::create($data);

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.faq.form', ['faq' => Faq::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        Faq::findOrFail($id)->update($request->validate(['pertanyaan' => 'required|string', 'jawaban' => 'required|string']));

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Faq::findOrFail($id)->delete();

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil dihapus.');
    }
}
