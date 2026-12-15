@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header">
                    <h1 class="page-title">ダッシュボード</h1>
                </div>

                <div class="card-body">


                    <div class="card mt-4">
                        <div class="card-header ">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="h6 mb-0">在庫アラート</h2>
                                <button class="refresh-button" id="refresh-stock-alerts">最新の情報に更新</button>
                            </div>

                        </div>

                        <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="section-title">
                                    <tr>
                                        <th>商品コード</th>
                                        <th>商品名</th>
                                        <th>カテゴリ</th>
                                        <th>在庫数</th>
                                        <th>発注点</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody id="stock-alert-body" data-item-url="{{ route('items.show', ['item' => '__ITEM_ID__']) }}">
                               {{-- API 在庫アラート --}}
                                </tbody>

                            </table>
                        </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                    <div class="card-header">
                        <h2 class="h6 mb-0">最近の入出庫（5件）</h2>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="section-title">
                                    <tr>
                                        <th>日時</th>
                                        <th>区分</th>
                                        <th>商品名</th>
                                        <th>数量</th>
                                        <th>担当者</th>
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
                                            <td>{{$stockMovement->item->name}}</td>
                                            <td class="text-end">{{$stockMovement->quantity}}</td>
                                            <td>{{$stockMovement->user->name}}</td>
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

    </div>
</div>
<script src="{{ asset('js/dashboard.js') }}"></script>
@endsection
