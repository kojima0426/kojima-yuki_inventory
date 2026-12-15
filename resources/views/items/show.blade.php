@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">商品詳細</h1>
                    <div class="items-button item-detail-actions">
                        <a href="{{ route('items.edit',$item->id) }}" class="items-create">編集</a>
                        <a href="{{ route('items.index') }}" class="items-clear">一覧へ戻る</a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif

                <div class="card-body">

                  <div class="item-detail">
                    <div class="item-image">
                         @if($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}">
                        @else
                        <span>no image</span>
                        @endif
                    </div>

                    <div class="item-info">
                    <dl class="item-detail-list">
                      <dt>商品コード</dt>
                      <dd>:　{{$item->item_code}}</dd>

                      <dt>商品名</dt>
                      <dd>:　{{$item->name}}</dd>

                      <dt>カテゴリ</dt>
                      <dd>:　{{$item->category->name}}</dd>

                      <dt>仕入先</dt>
                      <dd>:　{{$item->supplier->name}}</dd>

                      <dt>単価</dt>
                      <dd>:　{{ number_format($item->price) }}円</dd>

                      <dt>在庫数</dt>
                      <dd @class(['stock-warning' => $item->stock <= $item->reorder_point])>:　{{$item->stock}}個
                        @if($item->stock <= $item->reorder_point)
                        <span>⚠ 要発注 (発注点:{{$item->reorder_point}}個)</span>
                        @endif
                      </dd>

                      <dt>説明</dt>
                      <dd>:　{{$item->description}}</dd>
                    </dl>
                    </div>

                  </div>
                  <div class="item-stock-movement">
                      <a href="{{ route('stock-movements.create',$item->id) }}" class="item-stock-movement-button">入庫・出庫を登録する</a>
                  </div>

                  <div class="stock-movement-list">
                     <h2 class="stock-movement-heading">この商品の入出庫履歴</h2>
                     <span class="stock-movement-note">(新しい順・最新10件)</span>
                  </div>

                   <div class="table-responsive">
                              <table class="table table-bordered mb-0 stock-movement-table">
                                  <thead class="section-title">
                                      <tr>
                                          <th>日時</th>
                                          <th>区分</th>
                                          <th>数量</th>
                                          <th>担当者</th>
                                          <th>メモ</th>
                                      </tr>
                                  </thead>

                                  @forelse ($stockMovements as $stockMovement)
                                    <tbody>
                                        <tr>
                                            <td>{{ $stockMovement->created_at->format('Y/m/d H:i') }}</td>
                                            <td>
                                                @if($stockMovement->type==='in')
                                                <span class="type-in">入庫</span>
                                                @else
                                                <span class="type-out">出庫</span>
                                                @endif
                                            </td>
                                            <td class="text-end">{{$stockMovement->quantity}}</td>
                                            <td>{{$stockMovement->user->name}}</td>
                                            <td>{{$stockMovement->note}}</td>
                                        </tr>
                                    </tbody>
                                @empty
                                    <tbody>
                                        <tr>
                                            <td colspan="5" class="text-center">入出庫履歴はありません。</td>
                                        </tr>
                                    </tbody>
                                @endforelse




                              </table>

                          </div>
                </div>


    </div>
</div>
@endsection
