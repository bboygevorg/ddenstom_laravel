<template>
    <div>
        <!-- <div class="col-md-3">
            <input class="mb-3 form-control" placeholder="Search in Doctors list...." type="text" @input="searchDoctors(searchText)" v-model="searchText" />
        </div> -->
        <vue-select-image
            :dataImages="doctors_list"
            :is-multiple="true"
            :useLabel="true"
            :w="'50'"
            :h="'50'"
            :selectedImages="selectedimages"
            @onselectmultipleimage="onSelectMultipleImage"
        >
        </vue-select-image>
    </div>
</template>

<script>
export default {
    props: {
        images: {
            type: Array,
            default: () => [],
        },
        selectedimages: {
            type: Array,
            default: () => [],
        },
    },
    methods: {
        onSelectMultipleImage(event) {
            let ids = [];
            if (event.length) {
                ids = event.map((image) => image.id);
            }
            document.querySelector('#doctorIds').value = JSON.stringify(ids);
        },
        searchDoctors(searchText) {
            if (searchText) {
                const filterDoctors = this.doctors_list.filter((doctor) => doctor.alt.includes(searchText));
                this.doctors_list = filterDoctors;
            } else {
                this.doctors_list = this.images;
            }
        },
    },
    created() {
        this.doctors_list = JSON.parse(JSON.stringify(this.images));
    },
    data() {
        return {
            searchText: '',
            doctors_list: [],
        };
    },
};
</script>
