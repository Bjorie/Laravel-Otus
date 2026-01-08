@extends('layout.root')
@section('title','Регистрация')

@section('content')


<div class="row">
    <div class="col-md-6 offset-md-3">
        <h1 class="h2">Регистрация</h1>
        <form action="">
            
                <x-my-input label="Имя" type="text" placeholder="Имя пользователя"></x-my-input>
                <x-my-input label="Логин" type="text" placeholder="Логин"></x-my-input>
                <x-my-input label="Email адрес" type="email" placeholder="name@example.com"></x-my-input>
                <x-my-input label="Пароль" type="password" placeholder="Пароль"></x-my-input>
                <x-my-input label="Повтор пароля" type="password" placeholder="Повтор пароля"></x-my-input>
                <a class="license" href data-bs-toggle="modal" data-bs-target="#myModal">
                    Согласие на обработку персональных данных
                </a>


            <button type="submit" class="btn btn-primary">Регистрация</button>
        </form>
    </div>
</div>


<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="myModalLabel">Согласие на обработку...</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Даю согласие на обработку персональных данных!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Подтвердить</button>
        <button type="button" class="btn btn-primary">Отмена</button>
      </div>
    </div>
  </div>
</div>








@endsection


