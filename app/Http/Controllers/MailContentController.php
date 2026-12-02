<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMailContentRequest;
use App\Mail\SendMail;
use App\Models\MailContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailContentController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $constants = config('constants.randam_numbers');
        // 1. キー（ハッシュ文字列の配列）を数値添字の配列として取得する
        $keys = array_keys($constants);
        $randam_key = rand(0, 2);
        $rand_key_str = $keys[$randam_key];
        LOg::info('randam_key: ' . $randam_key . ', rand_key_str: ' . $rand_key_str);
        $contact_id = trim((string) $request->query('contact_id', ''), "'\"");
        $mail_content = null;
        if ($contact_id !== '') {
            $mail_content = MailContent::where('contact_id', $contact_id)
                ->where('created_at', '>=', now()->subDays(3))
                ->orderBy('created_at', 'asc')
                ->first();
        }
        return response()->json([
            'randam_key' => $randam_key,
            'rand_key_str' => $rand_key_str,
            'mail_content' => $mail_content,
        ]);
    }
    /**
     * Display the specified resource.
     */
    public function show(String $contact_id)
    {
        $mail_content = MailContent::where('contact_id', $contact_id)->where('created_at', '>=', now()->subDays(3))->first();
        return $mail_content ? response()->json($mail_content, 200) : response()->json([], 404);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMailContentRequest $request)
    {
        Log::info($request->all());
        $constants = config('constants.randam_numbers');
        // 配列のキー一覧を取得
        $keys = array_values($constants);
        $rand_key_correct  = $keys[$request->input('randam_key')] ?? "";
        if ($rand_key_correct  !== $request->input('rand_key')) {
            return response()->json([
                'message' => '入力番号が正しくありません。',
            ], 422);
        }
        $contact_id = $request->input('contact_id');
        Log::info($request->all());
        if (empty($contact_id)) {
            $previous_mail = MailContent::where('email', $request->input('email'))
                ->where('created_at', '>=', now()->subDays(3))
                ->whereNotNull('contact_id')
                ->where('contact_id', '!=', '')
                ->orderBy('created_at', 'asc')
                ->first();
            $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            $contact_id = $previous_mail?->contact_id ?? substr(str_shuffle($chars), 0, 15);
        }
        $request->merge([
            'contact_id' => $contact_id,
            'manager_mail' => 'tito40358@gmail.com',
        ]);
        try {
            $mail_content = MailContent::create($request->all());
            $send_mails = MailContent::where('contact_id', $mail_content->contact_id)->orderBy('created_at', 'desc')->get();
            //Mail::to($mail_content->email)->send(new SendMail($send_mails,true));
            Mail::to('tito40358@gmail.com')->send(new SendMail($send_mails,false));
        } catch (\Throwable $e) {
            Log::error('メール送信失敗: ' . $e->getMessage());
            return response()->json([
                'message' => '登録は成功しましたが、メール送信に失敗しました。',
                'data' => $mail_content,
            ], 500);
        }
        return response()->json([
            'message' => 'メールを送信しました。',
            'data' => $mail_content,
        ]);
    }
}
