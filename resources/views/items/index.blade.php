@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header">
                    <h1 class="page-title">商品一覧</h1>
                    <a href="{{ route('items.create') }}" class="items-create">＋ 新規登録</a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif


                    <div class="card mt-4">
                        <div class="card-header ">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="h6 mb-0">検索</h2>
                            </div>
                        </div>

                        <div class="card-body">

                        <form action="{{ route('items.index') }}" method="GET">
                          <div class="search-fields">
                            <div  class="search-field">
                                <label for="name">商品名</label>
                                <input type="text" id="name" name="name" value="{{request('name')}}">
                            </div>

                            <div  class="search-field">
                                <label for="category">カテゴリ</label>
                                <select id="category" name="category">
                                <option value="">すべて</option>
                                @foreach ($categories as $category)
                                <option value="{{$category->id}}"  @selected(request('category') == $category->id)>{{$category->name}}</option>
                                @endforeach
                                </select>
                             </div>

                            <div  class="search-field">
                                <label for="supplier">仕入先</label>
                                <select id="supplier" name="supplier">
                                <option value="">すべて</option>
                                @foreach ($suppliers as $supplier)
                                <option value="{{$supplier->id}}"  @selected(request('supplier') == $supplier->id)>{{$supplier->name}}</option>
                                @endforeach
                                </select>
                             </div>
                          </div>


                          <div class="search-actions">
                            <div class="low-stock-filter">
                              <input type="checkbox" id="low_stock" name="low_stock" value="1"  @checked(request('low_stock') === '1')>
                              <label for="low_stock">在庫が少ない商品のみ</label>
                            </div>

                            <div class="items-button">
                                <button type="submit" class="items-search">検索</button>
                                <a href="{{ route('items.index') }}" class="items-clear">クリア</a>
                            </div>
                          </div>

                        </form>

                          <div class="card-body">
                          <div class="table-responsive">
                              <table class="table table-bordered mb-0">
                                  <thead class="section-title">
                                      <tr>
                                          <th>画像</th>
                                          <th>商品コード</th>
                                          <th>商品名</th>
                                          <th>カテゴリ</th>
                                          <th>仕入先</th>
                                          <th>単価</th>
                                          <th>在庫数</th>
                                          <th></th>
                                      </tr>
                                  </thead>

                                  <tbody id="stock-items-body">
                                    @foreach ($items as $item)
                                        <tr @class(['low-stock-row' => $item->stock <= $item->reorder_point])>
                                          <td>
                                            @if ($item->image_path)
                                              <img class="item-list-image" src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}">
                                            @else
                                              no image
                                            @endif
                                          </td>
                                          <td>{{$item->item_code}}</td>
                                          <td><a class="item-name-link" href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
                                          <td>{{$item->category->name}}</td>
                                          <td>{{$item->supplier->name}}</td>
                                          <td>{{ number_format($item->price) }}円</td>
                                          <td class="stock-count">
                                            @if($item->stock <= $item->reorder_point)
                                            <span class="stock-warning">⚠</span>
                                            @endif
                                            {{$item->stock}}
                                            </td>

                                          <td class="items-row-actions">
                                            <a href="{{ route('items.show',$item->id) }}" class="items-detail">詳細</a>
                                            <form action="{{ route('items.destroy',$item->id) }}" method="POST"
                                            onsubmit="return confirm('本当に削除しますか？')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="items-delete">削除</button>
                                            </form>
                                          </td>
                                      </tr>
                                     @endforeach
                                  </tbody>


                              </table>
                              <div class="items-pagination">
                                  {{ $items->links() }}
                              </div>
                          </div>
                          </div>


                        </div>
                    </div>
                </div>

    </div>
</div>
@endsection
