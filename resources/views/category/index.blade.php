@extends('layouts.app',['title'=>'Data kategori'])

@section('content')

<h2>nala category</h2>

<a href="{{ route('category.create')}}" class="btn btn-dark">tambah kategory</a>

<table class="table">
  <thead>
    <tr>
      <th scope="col">no</th>
      <th scope="col">nama</th>
      <th scope="col">aksi</th>
 
    </tr>
  </thead>
  <tbody>
    @forelse ( $data as $d )

    <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>{{ $d->name }}</td>

      <td>
        <a href="{{ route('category.edit',$d->id) }}"> edit</a>
       <!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#hapus{{ $did }}">
  hapus
</button>

<!-- Modal -->
<div class="modal fade" id="hapus{{ $did }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">hapus data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <p>anda yakin ingin menghapus data ini? <strong>{{ $d->name }}</strong<>/p>
      </div>
    
      <form action="{{ route('category',$d->id) }}" method="post">
@csrf

@method('DELETE')

       <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">HAPUS</button>
      </div>
    </div>
  </div>
     </form> 
</div>
      </td>

    </tr>

            
    @empty

    <tr>
        <td colspan="3" class="text-center">data kosong</td>
    </tr>
        
    @endforelse
   
  </tbody>
</table>

@endsection