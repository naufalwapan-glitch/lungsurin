<?php
namespace App\Exports;
use App\Models\Item;
use Maatwebsite\Excel\Concerns\{FromCollection, WithHeadings};
class ItemsExport implements FromCollection, WithHeadings {
    public function collection() {
        return Item::with('category')->get()->map(fn($i) => [$i->name,$i->category->name,$i->condition,$i->location,$i->status]);
    }
    public function headings(): array { return ['Nama','Kategori','Kondisi','Lokasi','Status']; }
}
