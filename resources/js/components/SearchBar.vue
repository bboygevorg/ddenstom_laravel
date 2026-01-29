<template>
    <div>
        <div class="header">
            <h1 class="header-title"></h1>
            <!-- @lang('Places details') -->
            <div class="btn-toolbar header-toolbar">
                <button class="btn btn-sm btn-primary me-2" type="submit">Save</button>
                <!-- {{ __('Save') }} -->
                <div class="d-flex align-items-center ms-2">
                    <div class="filters form-inline">
                        <div class="input-group input-group-sm mb-0">
                            <div class="input-group-text"><i class="bi bi-search"></i></div>
                            <input @input="searchItem(searchQuery)" v-model="searchQuery" type="text" id="search"
                                class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <!-- <input type="hidden" id="places_data" value="{{ $places }}"> -->


            <div class="card mb-3" v-for="(place, index) in place_list" :key="index">
                <div class="card-header">
                    {{ place.title['en'] }}
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="mb-3 form-group" >
                            <label for="start-date"></label>
                            <input
                            type="date"
                            id="startDate"
                            v-model="places[place.id].start_date"
                          >
                          
                              
                        </div>
                        </div>

                        <div class="col-lg-4">
                            <input type="text">
                            <!-- {!! BootForm::date('End Date', "places[{$place->id}][end_date]")->value($place->details->end_date ?? '') !!} -->
                        </div>

                        <!-- <div class="col-lg-4">
                                <label for="places_{{ $place->id }}_is_paid" class="form-label">@lang('Paid Status')</label>
                                <select name="places[{{ $place->id }}][is_paid]" id="places_{{ $place->id }}_is_paid"
                                    class="form-select">
                                    <option value="0" {{ $place->details->is_paid == 0 ? 'selected' : '' }}>
                                        @lang('Not Paid')</option>
                                    <option value="1" {{ $place->details->is_paid == 1 ? 'selected' : '' }}>
                                        @lang('Paid')</option>
                                </select>
                            </div> -->
                    </div>
                </div>
            </div>

        </div>


    </div>
</template>

<script>
export default {
    props: [
        "places",
    ],
    data() {
        return {
            searchQuery: '',
            place_list: [],
            filteredPlaces: []
        };
    },
    created() {
        console.log('aaaa', this.places);

        if (typeof this.places === 'string') {
            this.place_list = JSON.parse(this.places)
        } else {
            this.place_list = [...this.places]
        }
        console.log('place_list', this.place_list);
    },
    methods: {
        performSearch() {
            this.$emit('search', this.searchQuery);
        },

        searchItem(searchQuery) {
            if (!searchQuery) {
                this.place_list = JSON.parse(this.places)
            } else {
                const filteredItems = this.filterByLanguage(this.place_list, 'en', searchQuery);

                console.log(filteredItems, 'filteredItems');
                this.place_list = filteredItems

                this.$emit('updateItems', filteredItems);
            }


        },
        filterByLanguage(items, language, searchText) {
            return items.filter(item => {
                // Check if the title exists in the specified language and contains the search text
                return item.title[language].toLowerCase().includes(searchText.toLowerCase());
            });
        }
    },
};
</script>