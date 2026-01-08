@extends('layout.root')

@section('title','Профиль')

@section('content')


<div class="row">
        <h1 class="h2">Профиль</h1>


    <div class="row">
        <div class="col-md-3 border-right">
            <div class="d-flex flex-column align-items-center text-center p-3 py-5"><img class="rounded-circle mt-5" width="150px" src="https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg"><span class="font-weight-bold">Edogaru</span><span class="text-black-50">edogaru@mail.com.my</span><span> </span></div>
        </div>
        <div class="col-md-5 border-right">
            <div class="p-3 py-5">

                    <x-my-input label="Имя" type="text" placeholder="Имя пользователя"></x-my-input>
                    <x-my-input label="Мобильный телефон" type="text" placeholder="Мобильный телефон"></x-my-input>
                    <x-my-input label="Адрес 1" type="text" placeholder="Адрес 1"></x-my-input>
                    <x-my-input label="Адрес 2" type="text" placeholder="Адрес 2"></x-my-input>
                    <x-my-input label="Email" type="email" placeholder="Email"></x-my-input>

                    <div class="row mt-3">
                    <div class="col-md-6"><label class="labels">Страна</label><input type="text" class="form-control" placeholder="Страна" value=""></div>
                    <div class="col-md-6"><label class="labels">Регион</label><input type="text" class="form-control" value="" placeholder="Регион"></div>
                </div>
                <div class="mt-5 text-center"><button class="btn btn-primary profile-button" type="button">Сохранить профиль</button></div>
    </div>
</div>
</div>









        



</div>
@endsection