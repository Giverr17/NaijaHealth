{{-- resources/views/dashboard/chatbot.blade.php --}}

@extends('layouts.app')
@section('title', 'AI Chatbot – NaijaHealth')

@section('topbar')
    <x-topbar title="AI Health Assistant" breadcrumb="Dashboard / AI Chatbot" />
@endsection

@section('content')
    {{-- [LIVEWIRE] Chatbot component --}}
    <livewire:chatbot />
@endsection