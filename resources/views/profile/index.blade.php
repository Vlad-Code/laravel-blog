@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
    @include('partials.profileHeader')
    <main class="py-16 lg:py-20">
        <div class="container">
            @if(session('status'))
                <div x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="max-w-[640px] mt-4 mx-auto p-6 xs:p-8 md:p-12 2xl:p-16 rounded-[20px] bg-purple mb-5">
                    {{ session('status') }}
                </div>
            @endif
            @if(session('password_status'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                     class="text-center p-4 my-4 rounded-lg shadow-xl bg-card">
                    {{ session('password_status') }}
                </div>
            @endif

            <div class="md:flex md:items-start md:justify-between md:space-x-4" x-data="{active: 1}">
                <div class="md:w-1/2 md:my-0 my-4 w-full p-2 xs:p-4 md:p-8 2xl:p-12 rounded-[20px] bg-purple">
                    <div class="p-4 cursor-pointer rounded-md" :class="{'bg-pink': active === 1}" @click="active = 1">
                        Редактировать профиль
                    </div>
                    <div class="p-4 cursor-pointer rounded-md" :class="{'bg-pink': active === 2}" @click="active = 2">
                        Изменить пароль
                    </div>
                </div>
                <div class="w-full p-6 xs:p-8 md:p-12 2xl:p-16 rounded-[20px] bg-purple">
                    <form class="space-y-3" x-show="active === 1" method="POST"
                          action="{{ route('profile.personal_data.update')  }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center justify-between">
                            <div><input type="file" name="avatar" id="avatar" class="hidden" x-ref="avatarInput">
                                <div class="mt-2"><img
                                        src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/nav/logo.svg') }}"
                                        alt="" class="rounded-full h-20 w-20 object-cover"></div>
                            </div>
                            <div class="flex items-center justify-between">
                                <button @click.prevent="$refs.avatarInput.click()" class="w-full btn btn-pink mt-2 mr-2"
                                        type="button"> Загрузить
                                </button>
                                @if(auth()->user()->avatar)
                                    <button type="submit" form="delete-avatar-form" class="w-full btn btn-outline mt-2"
                                            onclick="return confirm('Удалить аватарку?')">
                                        Удалить
                                    </button>
                                @else
                                    <button class="w-full btn btn-outline mt-2" type="button" disabled>Удалить</button>
                                @endif
                            </div>
                        </div>

                        <input
                            class="w-full h-14 px-4 rounded-lg border border-[#A07BF0] bg-white/10 focus:border-pink focus:shadow-[0_0_0_2px_#EC4176] outline-none transition text-white placeholder:text-white text-xxs md:text-xs font-semibold"
                            type="text"
                            name="name"
                            value="{{ auth()->user()->name }}"
                            required=""
                            placeholder="Имя">
                        @error('name')
                        <div class="text-pink text-xxs xs:text-xs">{{ $message }}</div>
                        @enderror

                        <input
                            class="w-full h-14 px-4 rounded-lg border border-[#A07BF0] bg-white/10 focus:border-pink focus:shadow-[0_0_0_2px_#EC4176] outline-none transition text-white placeholder:text-white text-xxs md:text-xs font-semibold"
                            type="email"
                            name="email"
                            value="{{ auth()->user()->email }}"
                            required=""
                            placeholder="E-mail"
                        >

                        @error('email')
                        <div class="text-pink text-xxs xs:text-xs">{{ $message }}</div>
                        @enderror

                        <button class="w-full btn btn-pink" type="submit"> Сохранить</button>

                        <div>
                            <div class="text-center p-4 my-4 rounded-lg shadow-xl bg-card"> Профиль
                                сохранен
                            </div>
                        </div>
                    </form>
                    <form class="space-y-3" x-show="active === 2" method="POST"
                          action="{{ route('profile.password.update') }}">
                        @csrf
                        @method('PUT')
                        <input
                            class="w-full h-14 px-4 rounded-lg border border-[#A07BF0] bg-white/10 focus:border-pink focus:shadow-[0_0_0_2px_#EC4176] outline-none transition text-white placeholder:text-white text-xxs md:text-xs font-semibold"
                            type="password"
                            name="current_password"
                            required=""
                            autocomplete="current-password"
                            placeholder="Текущий пароль"
                        >
                        @error('current_password')
                        <div class="text-pink text-xs">{{ $message }}</div>
                        @enderror

                        <input
                            class="w-full h-14 px-4 rounded-lg border border-[#A07BF0] bg-white/10 focus:border-pink focus:shadow-[0_0_0_2px_#EC4176] outline-none transition text-white placeholder:text-white text-xxs md:text-xs font-semibold"
                            type="password" name="password" required="" autocomplete="new-password"
                            placeholder="Новый пароль"
                        >
                        @error('password')
                        <div class="text-pink text-xs">{{ $message }}</div>
                        @enderror

                        <input
                            class="w-full h-14 px-4 rounded-lg border border-[#A07BF0] bg-white/10 focus:border-pink focus:shadow-[0_0_0_2px_#EC4176] outline-none transition text-white placeholder:text-white text-xxs md:text-xs font-semibold"
                            type="password" name="password_confirmation" required="" autocomplete="new-password"
                            placeholder="Повторите пароль"
                        >

                        <button class="w-full btn btn-pink" type="submit"> Сменить пароль</button>
                    </form>
                    @if(auth()->user()->avatar)
                        <form id="delete-avatar-form" method="POST" action="{{ route('profile.avatar.delete') }}"
                              class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </main>


    @include('partials.footer')
@endsection
