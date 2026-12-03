<?php
// Subject and body of each EmailService::TYPE_* email; {placeholders} come from the $data passed to send()
return [
    'login_otp' => [
        'subject' => 'OtterNova 로그인 코드',
        'body'    => "{full_name}님, 안녕하세요.\n\n로그인 코드는 {otp}입니다. 이 코드는 {minutes}분 후에 만료됩니다.\n\n로그인을 시도하지 않으셨다면 비밀번호를 변경해 주세요.",
    ],
    'account_activation' => [
        'subject' => 'OtterNova 계정을 활성화해 주세요',
        'body'    => "{full_name}님, 안녕하세요.\n\nOtterNova에 가입해 주셔서 감사합니다. 아래 링크를 열어 계정을 활성화해 주세요.\n\n{link}\n\n이 링크는 {hours}시간 후에 만료됩니다. 가입하지 않으셨다면 이 이메일을 무시하셔도 됩니다.",
    ],
    'account_exists'     => [
        'subject' => 'OtterNova 계정 안내',
        'body'    => "{full_name}님, 안녕하세요.\n\n누군가 이 이메일 주소로 OtterNova 가입을 시도했지만, 이미 계정이 있는 주소입니다. 여기에서 로그인할 수 있습니다.\n\n{link}\n\n비밀번호를 잊으셨다면 로그인 페이지의 \"비밀번호 찾기\"를 이용해 주세요. 본인이 아니라면 이 이메일을 무시하셔도 됩니다.",
    ],
    'password_reset'     => [
        'subject' => 'OtterNova 비밀번호 재설정',
        'body'    => "{full_name}님, 안녕하세요.\n\nOtterNova 계정의 비밀번호 재설정 요청을 받았습니다. 아래 링크를 열어 새 비밀번호를 설정해 주세요.\n\n{link}\n\n이 링크는 {minutes}분 후에 만료되며 한 번만 사용할 수 있습니다. 요청하지 않으셨다면 이 이메일을 무시하셔도 됩니다. 비밀번호는 변경되지 않습니다.",
    ],
];
