<?php
namespace App\Http\Controllers;
use App\Models\{Item, Category};
use App\Services\ContentModerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Gate, Storage};
class ItemController extends Controller {
    public function index(Request $r) {
        $items = Item::with('category')->where('status','tersedia')
            ->when($r->q, fn($x,$q) => $x->where('name','like',"%$q%"))
            ->when($r->category, fn($x,$c) => $x->where('category_id',$c))
            ->latest()->paginate(9)->withQueryString();
        return view('items.index', ['items'=>$items,'categories'=>Category::all()]);
    }
    public function mine(Request $r) {
        return view('items.mine', ['items'=>$r->user()->items()->latest()->get()]);
    }
    public function show(Item $item) { return view('items.show', compact('item')); }
    public function create() { return $this->form(new Item); }
    public function edit(Item $item) { Gate::authorize('manage',$item); return $this->form($item); }
    private function form(Item $item) { return view('items.form', ['item'=>$item,'categories'=>Category::all()]); }
    public function store(Request $r) {
        $item = $r->user()->items()->create($this->data($r, true));
        $r->user()->update(['whatsapp'=>$r->whatsapp]);
        return redirect()->route('items.show',$item)->with('ok','Barang ditambahkan.');
    }
    public function update(Request $r, Item $item) {
        Gate::authorize('manage',$item);
        $old = $item->photo;
        $item->update($this->data($r, false));
        // Nomor WA milik pemilik barang, juga saat admin yang mengubah.
        $item->user->update(['whatsapp'=>$r->whatsapp]);
        if ($item->wasChanged('photo')) Storage::disk('public')->delete($old);
        return redirect()->route('items.show',$item)->with('ok','Barang diperbarui.');
    }
    public function destroy(Item $item) {
        Gate::authorize('manage',$item);
        Storage::disk('public')->delete($item->photo);
        $item->delete();
        return back()->with('ok','Barang dihapus.');
    }
    public function adopted(Item $item) {
        Gate::authorize('manage',$item);
        $item->forceFill(['status'=>'diadopsi'])->save();
        return back()->with('ok','Ditandai sudah diadopsi.');
    }
    public function download(Item $item) {
        abort_unless(Storage::disk('public')->exists($item->photo), 404);
        return Storage::disk('public')->download($item->photo);
    }
    private function data(Request $r, bool $new): array {
        $d = $r->validate(['whatsapp'=>['required','regex:/^(0|62)8[0-9]{7,12}$/'],'category_id'=>'required|exists:categories,id','name'=>'required|max:100',
            'description'=>'required|max:1000','condition'=>'required|in:Seperti baru,Baik,Perlu perbaikan',
            'location'=>'required|max:150','photo'=>($new?'required':'nullable').'|image|mimes:jpg,jpeg,png,webp|max:2048']);
        // Anti-NSFW: periksa teks dan foto SEBELUM disimpan.
        app(ContentModerator::class)->check(
            implode("\n", [$d['name'], $d['description'], $d['location']]),
            $r->file('photo'));
        unset($d['whatsapp']); // disimpan di data user, bukan di barang
        if ($r->hasFile('photo')) $d['photo'] = $r->file('photo')->store('items','public');
        return $d;
    }
}
