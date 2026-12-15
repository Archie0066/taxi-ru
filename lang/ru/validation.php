<?php

return [
    'required' => 'Поле :attribute обязательно для заполнения.',
    'unique' => 'Такое значение поля :attribute уже существует.',
    'email' => 'Поле :attribute должно быть корректным email-адресом.',
    'min' => [
        'string' => 'Поле :attribute должно содержать минимум :min символов.',
    ],
    'confirmed' => 'Поле :attribute не совпадает с подтверждением.',
    'integer' => 'Поле :attribute должно быть целым числом.',
    'numeric' => 'Поле :attribute должно быть числом.',

    'attributes' => [
        'name' => 'Имя',
        'phone' => 'Телефон',
        'email' => 'Email',
        'password' => 'Пароль',
        'pickup_address' => 'Адрес подачи',
        'destination_address' => 'Адрес назначения',
        'class' => 'Класс автомобиля',
        'guest_phone' => 'Телефон',
        'experience' => 'Стаж вождения',
    ],
];
