@extends('app')
@include('layouts.navbar')
@section('content')
    <div class="container">
        <h1>Daftar User</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status Aktif</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <?php 
                if ($user->role == 'admin') {
                    $css = '-danger';
                } elseif ($user->role == 'user') {
                    $css = '-gray';
                } else {
                   $css = '-primary';
                }
                ?>
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge theme{{ $css }}">{{ $user->role }}</span></td>
                        <td>{{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>