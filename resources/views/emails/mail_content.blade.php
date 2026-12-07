<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
</head>

<body>

<div>
    <div>このメールアドレスは送信専用です。続きのコメントを入力する場合は、下記のリンクフォームから入力してください。(3日以内有効)</div>
    <div>{{ rtrim((string) config('app.frontend_url', 'http://localhost:3000'), '/') }}/?contact_id={{ optional($send_mails->first())->contact_id }}&is_public={{ $is_public ? 'true' : 'false' }}</div>
</div>
    
@foreach($send_mails as $send_mail)

    <h2>{{$send_mail->name}}さんより</h2>

    <h3>{{$send_mail->title}}</h3>

    <p>{{substr($send_mail->updated_at, 0, 4)."年".substr($send_mail->updated_at, 5, 2)."月".substr($send_mail->updated_at, 8, 2)."日 ".substr($send_mail->updated_at, 11, 2)."時".substr($send_mail->updated_at, 14, 2)."分"}}</p>

    <p>{!! nl2br(e($send_mail->content)) !!}</p>

    @if(!empty($send_mail->url))
        
    <p>{{$send_mail->url}}</p>

    @endif

    <p>------------</p>

@endforeach

</body>

</html>