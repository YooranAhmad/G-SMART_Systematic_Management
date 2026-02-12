@extends('layouts.app')

@section('content')
<div class="bg-slate-50 flex min-h-screen w-full">
    <!-- Left Side -->
    <div class="hidden lg:flex flex-col gap-4 w-1/2 justify-between bg-[hsl(var(--primary))] relative overflow-hidden p-12 text-white">
        <div class="absolute top-0 left-0 w-full h-full opacity-10">
            <div class="absolute top-[-20%] right-[-10%] w-[800px] h-[800px] border-[60px] border-white rounded-full transform rotate-12"></div>
            <div class="absolute bottom-[-10%] left-[-10%] w-[600px] h-[600px] border-[40px] border-white rounded-full transform rotate-12"></div>
        </div>
        <div class="relative z-10">
            <div class="flex items-center gap-2 mb-8">
                <div class="w-12 h-12 items-center justify-center border border-white/30 bg-white/20 backdrop-blur-sm flex rounded-full p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plane w-7 h-7 text-white"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"></path></svg>              
                </div>
                <h1 class="text-white uppercase text-3xl">G<span class="garuda-gradient-white-text">Smart</span></h1>
            </div>
            <p class="text-xl font-light text-blue-100 max-w-md leading-relaxed">Garuda Systematic Management And Action Tracking System</p>
        </div>
        <div class="relative z-10">
            <h1 class="text-white text-2xl mb-4">"Excellence in every detail, precision in every action."</h1>
            <p class="text-md font-light text-blue-100 max-w-md leading-relaxed">Internal Operation Management System</p>
        </div>
    </div>

    <!-- Right Side -->
    <div class="bg-white lg:flex flex-col gap-4 w-1/2 p-40">
        <div class="relative z-10">
            <h1 class="text-3xl font-bold text-black mb-2">Welcome Back</h1>
            <p class="text-md font-normal text-black/60 max-w-md leading-relaxed">Please sign in to your account</p>
        </div>
        <div class="mt-4 z-10">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <label class="block text-sm font-medium text-gray-700 my-2" for="username">Employee ID</label>
                <div class="relative">
                    <input type="text" class="flex w-full rounded-md border px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm pl-10 h-11 bg-slate-50 border-slate-200 my-4" placeholder="Enter employee id" name="employeeid" value="{{ old('employeeid') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user w-6 h-6 text-gray-500 absolute top-1/2 transform -translate-y-1/2 left-3"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                </div>
                <label class="block text-sm font-medium text-gray-700 my-2" for="password">Password</label>
                <div class="relative">
                    <input type="password" class="flex w-full rounded-md border px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm pl-10 h-11 bg-slate-50 border-slate-200 my-4" placeholder="Enter password" name="password" value="{{ old('password') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock w-6 h-6 text-gray-500 absolute top-1/2 transform -translate-y-1/2 left-3"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </div>
                <button type="submit" class="w-full p-2 bg-[hsl(var(--primary))] text-white rounded-lg hover:bg-[hsl(var(--primary)/0.8)] focus:bg-[hsl(var(--primary)/0.8)] my-4">Sign In</button>
            </form>
            <p class="text-sm text-center mt-4">Restricted access for authorized personnel only.</p>
        </div>
    </div>
</div>
@endsection
