<a class="btn btn-sm btn-warning" href="{{ route('items.edit',$i) }}">Ubah</a>
@if($i->status==='tersedia')<form method="post" action="{{ route('items.adopted',$i) }}" data-confirm="Tandai sudah diadopsi?">@csrf @method('PATCH')<button class="btn btn-sm btn-success">Sudah diadopsi</button></form>@endif
<form method="post" action="{{ route('items.destroy',$i) }}" data-confirm="Hapus barang ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
