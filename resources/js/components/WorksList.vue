<template>
    <div>
        <!-- <div class="col-md-3">
            <input class="mb-3 form-control" placeholder="Search in Works list...." type="text" @input="searchWorks(searchText)" v-model="searchText" />
        </div> -->
        <vue-select-image
            :dataImages="works_list"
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
            document.querySelector('#workIds').value = JSON.stringify(ids);
        },
        searchWorks(searchText) {
            if (searchText) {
                const filterWorks = this.works_list.filter((work) => work.alt.includes(searchText));
                this.works_list = filterWorks;
            } else {
                this.works_list = this.images;
            }
        },
    },
    created() {
        this.works_list = JSON.parse(JSON.stringify(this.images));
    },
    data() {
        return {
            searchText: '',
            works_list: [],
        };
    },
};
</script>
