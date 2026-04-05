@extends('cms.parent')

 @section('title' ,'Task Trashed')


@section('main-title' ,'Index Task')


@section('sub-title' ,'Index Task')


@section('styles')
<style>
.action-btn {
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    margin: 2px;
    font-size: 14px;
}

.view { background-color: #17a2b8; }
.edit { background-color: #ffc107; color: black; }
.delete { background-color: #dc3545; border: none; cursor: pointer; }
</style>

@endsection

@section('content')
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                  {{--  <h3 class="card-title">Country Table</h3>  --}}
                 <a  href="{{ route('tasks.create') }}"  class="btn btn-primary" type="submit">Add New Task</a>
                 <a  href="{{ route('tasks_forceAll') }}"  class="btn btn-danger" type="submit">Force Delete All</a>

                </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table class="table table-bordered">
                      <thead>

                        <tr>
                          <th style="width: 10px">Task_ID</th>
                          <th class="text-center">Task_Name</th>
                          <th class="text-center">Task_Description</th>
                          <th class="text-center">Task_Status</th>
                          <th class="text-center">User_ID</th>
                          <th class="text-center">Category_ID</th>
                          <th class="text-center">Action</th>
                        </tr>

                      </thead>
                      <tbody>
                        @foreach ($tasks as $task)
                        <tr class="align-middle">
                          <td class="text-center">{{ $task->id}}</td>
                          <td class="text-center">{{ $task->title}}</td>
                          <td class="text-center">{{ $task->description}}</td>
                          <td class="text-center">{{ $task->status}}</td>
                          <td class="text-center">{{ $task->user_id}}</td>
                          <td class="text-center">{{ $task->category_id}}</td>
                          <td class="text-center">
                         <a href="{{ route('tasks.show', $task->id) }}"
                         class="btn btn-sm btn-info"
                         title="show">
                         <i class="fa-solid fa-eye"></i>
                         </a>
                         <a href="{{ route('tasks_restored', $task->id) }}"
                         class="btn btn-sm btn-warning"
                           title="restore">
                          <i class="fa-solid fa-pen"></i>
                         </a>
                           <a href="{{ route('tasks_force', $task->id) }}"
                         class="btn btn-sm btn-danger"
                           title="force delete">
                          <i class="fa-solid fa-trash"></i>
                         </a>
                          {{--  <form action="{{ route('tasks_force', $task->id) }}"
                          method="POST"
                          style="display:inline-block;">
                           @csrf
                         @method('DELETE')  --}}
                         {{--  <button type="button" class="btn btn-sm btn-danger" onclick="performDelete({{ $task->id }} , this )" title="delet">  --}}
                         <i class="fa-solid fa-trash"></i>
                          </button>
                         </form>

                        </td>
                        </tr>
                         @endforeach
                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
                  {{--  <div class="card-footer clearfix">
                    <ul class="pagination pagination-sm m-0 float-end">
                      <li class="page-item">
                        <a class="page-link" href="#">&laquo;</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="#">1</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="#">2</a>
                      </li>
                      <li class="pagذe-item">
                        <a class="page-link" href="#">3</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="#">&raquo;</a>
                      </li>
                    </ul>
                  </div>  --}}
                  {{--  {{ $countries->links() }}  --}}

                </div>
                </div>
                </div>
                </div>
                </div>

@endsection

@section('scripts')
  <script>
   function performDelete(id , reference){
    confirmDestroy('/cms/admin/tasks_force/'+id , reference);

   }
  </script>

@endsection
