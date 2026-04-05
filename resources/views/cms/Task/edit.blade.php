@extends('cms.parent')

@section('title' ,'Edit')



@section('main-title' ,'Edit')



@section('sub-title' ,'Edit')



@section('styles')

@endsection

@section('content')

                <div class="card card-info card-outline mb-4">
                  <!--begin::Header-->
                  <div class="card-header">
                    <div class="card-title">Edit Task</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form class="needs-validation" novalidate>
                    <!--begin::Body-->
                    <div class="card-body">
                      <!--begin::Row-->
                      <div class="row g-3">
                        <!--begin::Col-->
                        <div class="col-md-6">
                          <label for="title" class="form-label">Task Title</label>
                          <input
                            type="text"
                            class="form-control"
                            id="title"
                            name="title"
                            value="{{$tasks->title}}"
                            required
                          />
                          <div class="valid-feedback">Looks good!</div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-6">
                          <label for="description" class="form-label">Task Description</label>
                          <input
                            type="text"
                            class="form-control"
                            id="description"
                            name="description"
                            value="{{$tasks->description}}"
                            required
                          />
                          <div class="valid-feedback">Looks good!</div>
                        </div>
                        <!--end::Col-->
                          />
                          <div class="valid-feedback">Looks good!</div>
                        </div>

                        <!--begin::Col-->
                        <div class="col-md-6">
                          <label for="status" class="form-label">Task Status</label>
                          <input
                            type="text"
                            class="form-control"
                            id="status"
                            name="status"
                            value="{{$tasks->status}}"
                            required
                          />
                          <div class="valid-feedback">Looks good!</div>
                        </div>
                        <!--end::Col-->


                        <!--begin::Col-->
                        <div class="col-md-6">
                          <label for="user_id" class="form-label">User ID</label>
                          <input
                            type="text"
                            class="form-control"
                            id="user_id"
                            name="user_id"
                            value="{{$tasks->user_id}}"
                            required
                          />
                          <div class="valid-feedback">Looks good!</div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-6">
                          <label for="category_id" class="form-label">Category ID</label>
                          <input
                            type="text"
                            class="form-control"
                            id="category_id"
                            name="category_id"
                            value="{{$tasks->category_id}}"
                            required
                          />
                          <div class="valid-feedback">Looks good!</div>
                        </div>
                        <!--end::Col-->







                        {{--  <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-6">
                          <label for="validationCustomUsername" class="form-label">Username</label>
                          <div class="input-group has-validation">
                            <span class="input-group-text" id="inputGroupPrepend">@</span>
                            <input
                              type="text"
                              class="form-control"
                              id="validationCustomUsername"
                              aria-describedby="inputGroupPrepend"
                              required
                            />
                            <div class="invalid-feedback">Please choose a username.</div>
                          </div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-6">
                          <label for="validationCustom03" class="form-label">City</label>
                          <input
                            type="text"
                            class="form-control"
                            id="validationCustom03"
                            required
                          />
                          <div class="invalid-feedback">Please provide a valid city.</div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-6">
                          <label for="validationCustom04" class="form-label">State</label>
                          <select class="form-select" id="validationCustom04" required>
                            <option selected disabled value="">Choose...</option>
                            <option>...</option>
                          </select>
                          <div class="invalid-feedback">Please select a valid state.</div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-6">
                          <label for="validationCustom05" class="form-label">Zip</label>
                          <input
                            type="text"
                            class="form-control"
                            id="validationCustom05"
                            required
                          />
                          <div class="invalid-feedback">Please provide a valid zip.</div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-12">
                          <div class="form-check">
                            <input
                              class="form-check-input"
                              type="checkbox"
                              value=""
                              id="invalidCheck"
                              required
                            />
                            <label class="form-check-label" for="invalidCheck">
                              Agree to terms and conditions
                            </label>
                            <div class="invalid-feedback">You must agree before submitting.</div>
                          </div>
                        </div>
                        <!--end::Col-->
                      </div>
                      <!--end::Row-->
                    </div>  --}}
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <button class="btn btn-info" type="button" onclick="performUpdate({{ $tasks->id }})">Update</button>
                      <a  href="{{ route('tasks.index') }}"  class="btn btn-primary" type="submit">Go back</a>

                    </div>
                    <!--end::Footer-->
                  </form>
                  <!--end::Form-->
                  <!--begin::JavaScript-->
                  <script>
                    // Example starter JavaScript for disabling form submissions if there are invalid fields
                    (() => {
                      'use strict';

                      // Fetch all the forms we want to apply custom Bootstrap validation styles to
                      const forms = document.querySelectorAll('.needs-validation');

                      // Loop over them and prevent submission
                      Array.from(forms).forEach((form) => {
                        form.addEventListener(
                          'submit',
                          (event) => {
                            if (!form.checkValidity()) {
                              event.preventDefault();
                              event.stopPropagation();
                            }

                            form.classList.add('was-validated');
                          },
                          false,
                        );
                      });
                    })();
                  </script>
                  <!--end::JavaScript-->
                </div>
@endsection

@section('scripts')
              <script>
                 function performUpdate(id){
                    let formData = new FormData();
                    formData.append('title',document.getElementById('title').value);
                    formData.append('description',document.getElementById('description').value);
                    formData.append('status',document.getElementById('status').value);
                    formData.append('user_id',document.getElementById('user_id').value);
                    formData.append('category_id',document.getElementById('category_id').value);

                    storeRoute('/cms/admin/tasks_update/'+id, formData)
                  }
                </script>
@endsection
