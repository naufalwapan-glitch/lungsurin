<div class="col-md-4"><div class="card h-100"><img src="{{ asset('storage/'.$i->photo) }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $i->name }}">
<div class="card-body"><h5>{{ $i->name }}</h5><p class="text-muted">{{ $i->category->name }} · {{ $i->condition }}</p><a class="btn btn-outline-success" href="{{ route('items.show',$i) }}">Detail</a></div></div></div>
