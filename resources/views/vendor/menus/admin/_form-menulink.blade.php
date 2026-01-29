@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var inner_page = document.getElementById('service_inner_page');
            var serviceList = document.querySelector('.services');
            var sectionList = document.querySelector('.service_section');
            var pageslist = document.querySelector('.pageslist');


            function toggleServiceList() {
                var innerPage = inner_page.checked;

                if (innerPage) {
                    serviceList.style.display = 'block';
                    sectionList.style.display = 'block';
                    pageslist.style.display = 'none';
                } else {
                    serviceList.style.display = 'none';
                    sectionList.style.display = 'none';
                    pageslist.style.display = 'block';
                }
            }

            toggleServiceList();
            inner_page.addEventListener('change', toggleServiceList);
        });
    </script>
@endpush
<div class="header">
    @include('core::admin._button-back', ['url' => $menu->editUrl(), 'title' => $menu->name])
    @include('core::admin._title', ['default' => __('New menulink')])
    @component('core::admin._buttons-form', ['model' => $model, 'langSwitcher' => true])
    @endcomponent
</div>

<div class="content">
    @include('core::admin._form-errors')

    {!! BootForm::hidden('id') !!}
    {!! BootForm::hidden('menu_id')->value($menu->id) !!}
    {!! BootForm::hidden('position') !!}
    {!! BootForm::hidden('parent_id') !!}
    <div class="row gx-3">
        <div class="col-sm-6">
        </div>
        <div class="col-sm-6">
            {!! BootForm::hidden('service_inner_page')->value(0) !!}
            {!! BootForm::checkbox(__('This is Service page'), 'service_inner_page') !!}
        </div>
    </div>
    <div class="row gx-3">
        <div class="col-sm-6">
            {!! TranslatableBootForm::text(__('Title'), 'title') !!}
            <div class="mb-3">
                {!! TranslatableBootForm::hidden('status')->value(0) !!}
                {!! TranslatableBootForm::checkbox(__('Published'), 'status') !!}
            </div>
            {!! TranslatableBootForm::textarea(__('Description'), 'description')->rows(3) !!}
            <file-manager related-table="{{ $model->getTable() }}" :related-id="{{ $model->id ?? 0 }}"></file-manager>
            <file-field type="image" field="image_id" :init-file="{{ $model->image ?? 'null' }}"></file-field>
        </div>


        <div class="col-sm-6">
            <div class="pageslist">
            {!! BootForm::select(__('Page'), 'page_id', Pages::allForSelect()) !!}
            {!! BootForm::select(__('Section'), 'section_id', ['' => '']) !!}
        </div>
            <div class="services" style="display: none">
                {!! BootForm::select(__('Services'), 'service_id', Services::allForSelect()) !!}
            </div>
            <div class="service_section" style="display: none">
                {!! BootForm::select(__('Section'), 'service_section_id', ['' => '']) !!}
            </div>
            {!! TranslatableBootForm::text(__('Url'), 'url')->placeholder('http://') !!}
            {!! BootForm::select(__('Target'), 'target', ['' => __('Active tab'), '_blank' => __('New tab')]) !!}
            {!! BootForm::text(__('Class'), 'class') !!}
        </div>
    </div>
    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const selectPage = document.getElementById('page_id');
                const selectSection = document.getElementById('section_id');
                const selectedSectionId = parseInt('{{ $model->section_id }}');

                function initSelect() {
                    for (let i = selectSection.length - 1; i >= 0; i--) {
                        if (selectSection.options[i].value !== '') {
                            selectSection.remove(i);
                        }
                    }
                }

                function getSections() {
                    initSelect();
                    const pageId = selectPage.options[selectPage.selectedIndex].value;
                    if (!pageId) {
                        return;
                    }

                    // Get sections and create <option> elements.
                    fetch('/api/pages/' + pageId + '/sections?sort=position&fields[page_sections]=id,position,title', {
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                Authorization: `Bearer ${document.head.querySelector('meta[name="api-token"]').content}`,
                                'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
                            },
                        })
                        .then((response) => response.json())
                        .then((data) => {
                            const sections = data.data;
                            for (let i = 0; i < sections.length; i++) {
                                let option = document.createElement('option');
                                option.value = sections[i].id;
                                option.innerHTML = sections[i].title_translated + ' (#' + sections[i].id + ')';
                                if (sections[i].id === selectedSectionId) {
                                    option.selected = true;
                                }
                                selectSection.appendChild(option);
                            }
                        });
                }

                getSections();
                selectPage.onchange = getSections;


                const selectService = document.getElementById('service_id');
                const selectServiceSection = document.getElementById('service_section_id');
                const selectedServiceSectionId = parseInt('{{ $model->service_section_id }}');

                function initServiceSelect() {
                    for (let i = selectServiceSection.length - 1; i >= 0; i--) {
                        if (selectServiceSection.options[i].value !== '') {
                            selectServiceSection.remove(i);
                        }
                    }
                }

                function getServiceSections() {
                    initServiceSelect();
                    const serviceId = selectService.options[selectService.selectedIndex].value;
                    if (!serviceId) {
                        return;
                    }

                    // Get sections and create <option> elements.
                    fetch('/api/services/' + serviceId +
                            '/sections?sort=position&fields[service_sections]=id,position,title', {
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    Authorization: `Bearer ${document.head.querySelector('meta[name="api-token"]').content}`,
                                    'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
                                },
                            })
                        .then((response) => response.json())
                        .then((data) => {
                            const servicesections = data.data;
                            for (let i = 0; i < servicesections.length; i++) {
                                let option = document.createElement('option');
                                option.value = servicesections[i].id;
                                option.innerHTML = servicesections[i].title_translated + ' (#' + servicesections[i]
                                    .id + ')';
                                if (servicesections[i].id === selectedServiceSectionId) {
                                    option.selected = true;
                                }
                                selectServiceSection.appendChild(option);
                            }
                        });
                }

                getServiceSections();
                selectService.onchange = getServiceSections;
            });
        </script>
    @endpush
</div>
