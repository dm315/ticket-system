@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/typeahead-js/typeahead.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}"/>
    <link rel="stylesheet"
          href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}"/>
@endsection


<section>

    <div class="mb-3 ms-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-style2 mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard.home') }}" class="h5">خانه</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="javascript:void(0);" class="h5">تیکت ها</a>
                </li>
                <li class="breadcrumb-item active h5">لیست تســک های {{ $is_owner ? 'ارسالی' : 'دریافت شده' }}</li>
            </ol>
        </nav>
    </div>


    <!-- DataTable with Buttons -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                <div class="card-header flex-column flex-md-row">
                    <div class="head-label text-center"><h5 class="card-title mb-0">لیست تســـک
                            های {{ $is_owner ? 'ارسالی' : 'دریافتی' }} -
                            ({{auth()->user()->fullName}})</h5>
                    </div>
                    <div class="dt-action-buttons text-end pt-3 pt-md-0">
                        <div class="dt-buttons flex-wrap">

                            <button type="button" wire:click.prevent="recycleBin"
                                    class="btn btn-label-facebook me-2" tabindex="0"><span><i
                                            class="fas fa-trash-arrow-up"></i> <span class="d-none d-sm-inline-block">سطل زباله ({{ auth()->user()->tasks()->onlyTrashed()->count() }})</span></span>
                            </button>

                            <a href="{{ route('dashboard.tasks.add') }}"
                               class="btn btn-secondary create-new btn-primary" tabindex="0"><span><i
                                            class="bx bx-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">افزودن تســک جدید</span></span>
                            </a>


                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-md-9 d-flex justify-content-start">
                        <div class="dataTables_length" id="DataTables_Table_0_length"><label>نمایش
                                <select
                                        wire:model.live="perPage"
                                        class="form-select form-select-sm">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="75">75</option>
                                    <option value="100">100</option>
                                </select>
                                ردیف
                            </label>
                        </div>

                        <div class="dataTables_length ms-3" id="DataTables_Table_0_length"><label>
                                نوع تســـک:
                                <select
                                        wire:model.live="task_type"
                                        class="form-select form-select-sm">
                                    <option value="">همه</option>
                                    <option value="0">تیکت</option>
                                    <option value="1">وظیفه</option>
                                </select>
                            </label>
                        </div>
                        <div class="dataTables_length ms-3" id="DataTables_Table_0_length"><label>
                                الویت تســـک:
                                <select
                                        wire:model.live="priority_type"
                                        class="form-select form-select-sm">
                                    <option value="">همه</option>
                                    <option value="0">عادی</option>
                                    <option value="1">لحظه ای</option>
                                    <option value="2">آنی</option>
                                </select>
                            </label>
                        </div>

                        <div class="dataTables_length ms-3" id="DataTables_Table_0_length">
                            <label>
                                نوع مشاهده:
                                <select
                                        wire:model.live="is_owner"
                                        class="form-select form-select-sm">
                                    <option value="0">تسک های دریافتی</option>
                                    <option value="1" selected>تسک های ارسالی</option>
                                </select>
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3 d-flex justify-content-center justify-content-md-end">
                        <div id="DataTables_Table_0_filter" class="dataTables_filter"><label>جستجو:
                                <input
                                        wire:model.live.debounce.500ms="search"
                                        type="search"
                                        class="form-control form-control-sm"
                                        placeholder="بر اساس شناسه و عنوان..."
                                />
                            </label>
                        </div>
                    </div>
                </div>
                <table class="datatables-basic table border-top dataTable no-footer dtr-column table-responsive text-nowrap" id="DataTables_Table_0"
                       aria-describedby="DataTables_Table_0_info">
                    <thead>
                    <tr>
                        @include('livewire.partials.table-sortable-th-head',['name' => 'subject', 'displayName' => 'عنوان'])
                        @include('livewire.partials.table-sortable-th-head',['name' => 'type', 'displayName' => 'نوع'])
                        <th tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1">ایجاد کننده</th>
                        @include('livewire.partials.table-sortable-th-head',['name' => 'priority', 'displayName' => 'الویت'])
                        <th tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1">وضعیت</th>
                        @include('livewire.partials.table-sortable-th-head',['name' => 'created_at', 'displayName' => 'تاریخ ایجاد'])
                        @include('livewire.partials.table-sortable-th-head',['name' => 'due_date', 'displayName' => 'مهلت انجام'])
                        <th tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($tasks as $key => $task)

                        <tr class="{{ $key % 2 == 0 ? 'even' : 'odd' }}" wire:key="{{ $task->id }}">
                            <td>
                                <span class="emp_name text-truncate">{{ str($task->subject)->limit(40) }}</span>
                            </td>
                            <td>
                                @if($task->type == 0)
                                    <span class="fw-bold badge bg-label-primary">تیکت</span>
                                @else
                                    <span class="fw-bold badge bg-label-vimeo">وظیفه</span>
                                @endif
                            </td>
                            <td>{{ $task->owner()->fullName ?? '' }}</td>
                            <td>
                                @if($task->priority == 0)
                                    <span class="fw-bold {{  randomBadge() }}">عادی</span>
                                @elseif($task->priority == 1)
                                    <span class="fw-bold {{ randomBadge() }}">لحظه ای</span>
                                @else
                                    <span class="fw-bold {{ randomBadge() }}">آنی</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold badge bg-label-{{ $task->taskStatus['color'] }}">{{ $task->taskStatus['status'] }}</span>
                            </td>
                            <td>{{ jalaliDate($task->created_at, "%d %B %Y , H:i") }}</td>
                            <td>
                                @if(dayCount(null,$task->due_date) > 0)
                                    {{ dayCount(null,$task->due_date) }} روز
                                @elseif($task->due_date === null)
                                    -
                                @else
                                    <span class="badge bg-label-secondary fw-bold">منقــضی شده</span>
                                @endif
                            </td>

                            @if($is_owner)
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-icon rounded-pill dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" style="">
                                        <li><a class="dropdown-item" href="{{ route('dashboard.tasks.edit', $task) }}">
                                                <i class="bx bxs-edit"></i> ویرایش</a></li>
                                        <li><a class="dropdown-item" role="button" type="button"> <i
                                                        class="fa-regular fa-eye"></i> جزییات</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a role="button" type="button"
                                               wire:click.prevent="showConfirmDelete({{ $task->id }})"
                                               class="dropdown-item text-danger"><i
                                                        class="bx bxs-trash-alt"></i> حذف</a></li>
                                    </ul>
                                </td>
                            @else
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-icon rounded-pill dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" style="">
                                        <li>
                                            <a class="dropdown-item" role="button" type="button">
                                                <i class="fa-regular fa-eye"></i> جزییات
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                               wire:click.prevent="showChangeStatusModal({{ $task->id }})"
                                               role="button" type="button">
                                                <i class="fa-solid fa-rotate"></i>
                                                تغییر وضعیت
                                            </a>
                                        </li>
                                    </ul>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr class="odd text-center">
                            <td colspan="8" class="dataTables_empty">رکوردی با این مشخصات پیدا نشد</td>
                        </tr>

                    @endforelse

                    </tbody>
                </table>
                <div class="row">
                    <div class="col-sm-12 col-md-6">
                        <div class="dataTables_info" id="DataTables_Table_0_info" role="status" aria-live="polite">
                            نمایش 1 تا {{ $perPage }} از {{ $tasks->count() }} تسک
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        {{ $tasks->links('vendor.livewire.custom-pagination-view') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ DataTable with Buttons -->

    @include('livewire.partials.tasks-recycle-bin-modal')
    @include('livewire.partials.change-status-modal', ['type' => 0])
</section>


@section('script')
    <script src="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.js') }}"></script>
    <script>
        window.addEventListener('livewire:initialized', () => {
            Livewire.on('show-recycleBin', () => {
                $('#modalTop').modal('show');
            })
            Livewire.on('show-changeStatus', () => {
                $('#changeStatus').modal('show');
            })
            Livewire.on('hide-changeStatus', () => {
                $('#changeStatus').modal('hide');
            })
        })
    </script>
@endsection
