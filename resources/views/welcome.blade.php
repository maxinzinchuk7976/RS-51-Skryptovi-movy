@extends('layouts.app')
@section('title', 'Головна сторінка')
@section('content')
    @auth
       <p>Вітаю, {{ auth()->user()->name }} </p>
    @endauth
    <h1>Система обліку товару.</h1>
    <p>- Католог зареєстрованих товарів</p>
    <p>- Пошук товару за параметрами</p>
    <p>- Реєстрування та редагування товарів</p>
@endsection
