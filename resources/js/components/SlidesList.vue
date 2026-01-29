<template>
    <div>
        <!-- <div class="col-md-3">
            <input class="mb-3 form-control" placeholder="Search in Slides list...." type="text" @input="searchSlides(searchText)" v-model="searchText" />
        </div> -->
        <vue-select-image
            :dataImages="slides_list"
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
            document.querySelector('#slideIds').value = JSON.stringify(ids);
        },
        searchSlides(searchText) {
            if (searchText) {
                const filterSlides = this.slides_list.filter((slide) => slide.alt.includes(searchText));
                this.slides_list = filterSlides;
            } else {
                this.slides_list = this.images;
            }
        },
    },
    created() {
        this.slides_list = JSON.parse(JSON.stringify(this.images));
    },
    data() {
        return {
            searchText: '',
            slides_list: [],
        };
    },
};
</script>
