<?php

  return [

      //入力されてない場合
      'required' => ':attributeを入力してください。',

      //文字数制限
      'min' => [
          'string' => ':attributeは:min文字以上で入力してください。',
      ],
      'max' => [
          'string' => ':attributeは:max文字以内で入力してください。',
      ],

      //ほか
      'email' => '正しいメールアドレスを入力してください。',
      'unique' => 'この:attributeは既に登録されています。',
      'regex' => ':attributeは半角英数字のみで入力してください。',
      'same' => ':otherと:attributeが一致していません。',

      //各項目
      'attributes' => [
          'username' => 'ユーザー名',
          'email' => 'メールアドレス',
          'password' => 'パスワード',
          'password_confirmation' => '確認用パスワード',
      ],
  ];
