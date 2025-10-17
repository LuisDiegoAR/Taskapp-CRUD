<?php

return[
 'email' => [
          'is_unique' => 'Ese correo electronico se encuentra registrado ya'
     ],
      'password_confirmation' => [
          'required' => 'Por favor, confirme la contraseña',
             'matches' => 'Introduzca la contraseña de nuevo'
       ]      


];
