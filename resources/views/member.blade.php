@extends('layouts.admin_base')

@section('title', '会員一覧')

@section('content')

<div class="header">
    <h1>
        <a href="{{ route('home') }}" class="top">TOP</a> > 会員一覧
    </h1>
    <div class="title">会員一覧</div>
</div>

<br>

<div class="accountTable memberTable">
    <table class="table">
        <thead class="tableThead">
            <tr>
                <th scope="col">名前</th>
                <th scope="col">フリガナ</th>
                <th scope="col">メールアドレス</th>
                <th scope="col">電話番号</th>
                <th scope="col">都道府県</th>
                <th scope="col">市町村</th>
                <th scope="col">番地・アパート名</th>
                <th scope="col">備考欄</th>
            </tr>
        </thead>

        <tbody class="tableTbody">
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->name_kana }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->prefecture }}</td>
                    <td>{{ $user->city }}</td>
                    <td>{{ $user->address }}</td>
                    <td>{{ $user->remarks }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection