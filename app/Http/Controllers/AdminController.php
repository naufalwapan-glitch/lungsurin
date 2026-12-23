<?php
namespace App\Http\Controllers;
use App\Exports\ItemsExport;
use App\Models\{Item, Category};
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
class AdminController extends Controller {
    public function index() {
        return view('admin.index', ['items'=>Item::with('user','category')->get(),
            'categories'=>Category::withCount('items')->get()]);
    }
    public function store(Request $r) {
        Category::create($r->validate(['name'=>'required|max:50|unique:categories']));
        return back()->with('ok','Kategori ditambahkan.');
    }
    public function update(Request $r, Category $category) {
        $category->update($r->validate(['name'=>'required|max:50|unique:categories,name,'.$category->id]));
        return back()->with('ok','Kategori diubah.');
    }
    public function destroy(Category $category) {
        if ($category->items()->exists()) return back()->with('ok','Gagal: kategori masih dipakai.');
        $category->delete();
        return back()->with('ok','Kategori dihapus.');
    }
    public function excel() { return Excel::download(new ItemsExport, 'barang.xlsx'); }
    public function pdf() { return Pdf::loadView('admin.pdf', ['items'=>Item::with('category')->get()])->download('barang.pdf'); }
}
