<!--memanggil file app.blade.php-->
@extends('layouts.app')

<!--mengirimkan nilai ke tittle untuk ditampilkan-->
@section('title','Login')

<!-- batas awal isi konten -->
 @section('content')

 @include('layouts.navbar')

 <h1>Ini Dashboard</h1>
 <form action="{{ route('logout') }}" method="POST">
     @csrf
     <button type="submit" class="btn btn-danger">logout</button>
 </form>


<!-- batas Akhir isi konten -->
 @endsection