@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">{{ $supplier === null ? '仕入先登録' : '仕入先編集' }}</h1>
                </div>

                <div class="card-body">
                    <form class="supplier-form" action="{{ $supplier === null? route('suppliers.store'): route('suppliers.update', $supplier->id) }}"
                            method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($supplier !== null)
                        @method('PUT')
                    @endif

                    <div class="item-form-field">
                      <label for="name">仕入先名 <span class="required-mark">＊</span></label>
                      <div class="item-form-control">
                        <input type="text" id="name" name="name" value="{{ old('name', $supplier?->name) }}">
                        @error('name')
                          <p class="item-form-error">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>

                    <div class="item-form-field">
                      <label for="phone">電話番号</label>
                      <div class="item-form-control">
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $supplier?->phone) }}">
                        @error('phone')
                          <p class="item-form-error">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>

                    <div class="item-form-field">
                      <label for="email">メールアドレス</label>
                      <div class="item-form-control">
                        <input type="email" id="email" name="email" value="{{ old('email', $supplier?->email) }}">
                        @error('email')
                          <p class="item-form-error">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>

                     <div class="item-form-field">
                      <label for="address">住所</label>
                      <div class="item-form-control">
                        <input type="text" id="address" name="address" value="{{ old('address', $supplier?->address) }}">
                        @error('address')
                          <p class="item-form-error">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>


                    <div class="create-button">
                      <a href="{{ route('suppliers.index') }}" class="items-clear">キャンセル</a>
                      <button type="submit" class="items-create">{{ $supplier === null ? '登録する' : '更新する' }}</button>
                    </div>

                  </form>


                </div>


    </div>
</div>
@endsection
