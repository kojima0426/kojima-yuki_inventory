@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">入出庫登録</h1>
                </div>

                <div class="card-body">

                  <div class="card-header ">
                    <div class="movement-item-summary">
                      <dl class="item-detail-list">
                        <dt>商品名</dt>
                        <dd>:　{{ $item->item_code }}　{{ $item->name }}</dd>

                        <dt>現在の在庫数</dt>
                        <dd >:　{{$item->stock}}個</dd>
                      </dl>
                    </div>
                  </div>

                  <form class="movement-form" action="{{ route('stock-movements.store',$item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="stock-movements-form-field">
                      <span id="movement-type-label">区分 <span class="required-mark">＊</span></span>
                      <div class="item-form-control">
                        <div class="movement-type-options" role="group" aria-labelledby="movement-type-label">
                        <label><input type="radio" name="type" id="type_in" value="in" @checked(old('type') === 'in')>入庫</label>
                        <label><input type="radio" name="type" id="type_out" value="out" @checked(old('type') === 'out')>出庫</label>
                        </div>
                        @error('type')
                          <p class="item-form-error">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>

                    <div class="stock-movements-form-field">
                      <label for="quantity">数量 <span class="required-mark">＊</span></label>
                      <div class="item-form-control">
                        <div class="item-input-unit">
                          <input type="number" name="quantity" id="quantity" min="1" value="{{old('quantity')}}">
                          <span>個</span>
                        </div>
                        @error('quantity')
                          <p class="item-form-error">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>

                     <div class="stock-movements-form-field">
                      <label for="note">メモ</label>
                      <div class="item-field-content">
                        <input type="text" name="note" id="note" value="{{old('note')}}">
                        <span class="item-form-note">例：定期発注分、営業部へ　など</span>
                        @error('note')
                          <p class="item-form-error">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>

                      <div class="create-button">
                      <a href="{{ route('items.show', $item->id) }}" class="items-clear">キャンセル</a>
                      <button type="submit" class="items-create">登録する</button>
                    </div>

                  </form>
                </div>


    </div>
</div>
@endsection
