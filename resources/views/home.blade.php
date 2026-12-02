@extends('layouts.app')

@section('content')
<div style="text-align: center; margin-bottom: 40px;">
    <h1 style="color: #1e3a8a; margin-bottom: 10px;">أهلا بيك في نظام المرتبات والشئون 👋</h1>
    <p style="color: #64748b;">منظومة إلكترونية متكاملة لإدارة شئون العاملين والرواتب</p>
</div>
@php
    $cardStyle = 'background:#fff; border-radius:16px; padding:30px 15px; text-align:center; text-decoration:none; color:#1e293b; font-weight:700; font-size:17px; box-shadow:0 4px 15px rgba(0,0,0,.08); transition:transform .2s;';
    $hover = 'onmouseover="this.style.transform=\'translateY(-5px)\'" onmouseout="this.style.transform=\'translateY(0)\'"';
@endphp
@if(auth()->user()->isAdmin())
<div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px;">
    <a href="/branches" style="{{ $cardStyle }}" {!! $hover !!}>
        <div style="font-size: 40px; margin-bottom: 10px;">🏬</div>
        الفروع
    </a>
    <a href="/departments" style="{{ $cardStyle }}" {!! $hover !!}>
        <div style="font-size: 40px; margin-bottom: 10px;">🏢</div>
        الأقسام
    </a>
    <a href="/job-titles" style="{{ $cardStyle }}" {!! $hover !!}>
        <div style="font-size: 40px; margin-bottom: 10px;">💼</div>
        الوظائف
    </a>
    <a href="/employees" style="{{ $cardStyle }}" {!! $hover !!}>
        <div style="font-size: 40px; margin-bottom: 10px;">👥</div>
        الموظفين
    </a>
    <a href="/salary-months" style="{{ $cardStyle }}" {!! $hover !!}>
        <div style="font-size: 40px; margin-bottom: 10px;">💰</div>
        المرتبات
    </a>
</div>
@else
<div style="max-width: 240px; margin: 0 auto;">
    <a href="/salary-months" style="{{ $cardStyle }} display:block;" {!! $hover !!}>
        <div style="font-size: 40px; margin-bottom: 10px;">💰</div>
        المرتبات
    </a>
</div>
@endif
@endsection