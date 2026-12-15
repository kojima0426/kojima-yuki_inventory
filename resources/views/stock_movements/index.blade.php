@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">入出庫履歴</h1>
                </div>

                <div class="card-body">
                  <div class="table-responsive">
                              <table class="table table-bordered mb-0 movement-history-table">
                                  <thead class="section-title">
                                      <tr>
                                          <th class="movement-history-date">日時</th>
                                          <th>区分</th>
                                          <th class="movement-history-code">商品コード</th>
                                          <th>商品名</th>
                                          <th>数量</th>
                                          <th>担当者</th>
                                          <th class="movement-history-note">メモ</th>
                                      </tr>
                                  </thead>

                                  <tbody id="stock-items-body">
                                    @foreach ($stockMovements as $stockMovement)
                                        <tr>
                                          <td>{{$stockMovement->created_at->format('Y/m/d H:i')}}</td>
                                          <td class="stock-type">
                                            @if($stockMovement->type=== 'in')
                                            <span class="type-in">入庫</span>
                                            @else
                                            <span class="type-out">出庫</span>
                                            @endif
                                          </td>
                                          <td>{{$stockMovement->item->item_code}}</td>
                                          <td><a class="item-name-link" href="{{ route('items.show', $stockMovement->item) }}">{{ $stockMovement->item->name }}</a></td>
                                          <td>{{$stockMovement->quantity}}</td>
                                          <td>{{$stockMovement->user->name}}</td>
                                          <td>{{$stockMovement->note}}</td>
                                      </tr>
                                     @endforeach
                                  </tbody>
                              </table>
                              <div class="items-pagination">
                                  {{ $stockMovements->links() }}
                              </div>
                     </div>
                </div>


    </div>
</div>
@endsection
