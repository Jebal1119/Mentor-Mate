<template>
    <q-page class="main-page"  id="">
        <section class="page-section q-mb-md" >
            <div class="container-fluid">
                <div class="row q-col-gutter-x-md">
                    <div  class="col comp-grid" >
                    </div>
                    <div  class="col-md-3 col-4 comp-grid" >
                        <record-count api-path="components_data/getcount_marks" max="" v-slot="record">
                        <q-btn align="left" outline  unelevated    :rounded="false"  block no-caps text-color="pink-10" color="pink" :to="`/marks`" padding="md" class="full-width animated zoomIn" >
                            <q-icon class=" q-mr-md" color="pink" style="opacity:1" size="40px" name="bookmark_border"></q-icon>
                            <div class="flex-column text-left">
                                <div class="text-bold">Marks</div>
                                <div class="text-caption">Total Marks</div>
                            </div>
                            <div class="text-h5 absolute-top-right q-ma-md q-mt-lg">
                                <span v-if="!record.loading">{{ record.num }}</span>
                                <q-spinner v-else size="14px" />
                            </div>
                        </q-btn>
                        </record-count>
                    </div>
                    <div  class="col-md-3 col-4 comp-grid" >
                        <record-count api-path="components_data/getcount_personaldetails" max="" v-slot="record">
                        <q-btn align="left" outline  unelevated    :rounded="false"  block no-caps text-color="pink-10" color="pink" :to="`/personaldetails`" padding="md" class="full-width animated zoomIn" >
                            <q-icon class=" q-mr-md" color="pink" style="opacity:1" size="40px" name="person"></q-icon>
                            <div class="flex-column text-left">
                                <div class="text-bold">Personaldetails</div>
                                <div class="text-caption">Total Personaldetails</div>
                            </div>
                            <div class="text-h5 absolute-top-right q-ma-md q-mt-lg">
                                <span v-if="!record.loading">{{ record.num }}</span>
                                <q-spinner v-else size="14px" />
                            </div>
                        </q-btn>
                        </record-count>
                    </div>
                    <div  class="col-md-3 col-4 comp-grid" >
                        <record-count api-path="components_data/getcount_students" max="" v-slot="record">
                        <q-btn align="left" outline  unelevated    :rounded="false"  block no-caps text-color="pink-10" color="pink" :to="`/students`" padding="md" class="full-width animated zoomIn" >
                            <q-icon class=" q-mr-md" color="pink" style="opacity:1" size="40px" name="person_pin"></q-icon>
                            <div class="flex-column text-left">
                                <div class="text-bold">Students</div>
                                <div class="text-caption">Total Students</div>
                            </div>
                            <div class="text-h5 absolute-top-right q-ma-md q-mt-lg">
                                <span v-if="!record.loading">{{ record.num }}</span>
                                <q-spinner v-else size="14px" />
                            </div>
                        </q-btn>
                        </record-count>
                    </div>
                </div>
            </div>
        </section>
        <section class="page-section q-mb-md" >
            <div class="container-fluid">
                <div class="row q-col-gutter-x-md">
                    <div  class="col comp-grid" >
                        <q-card bordered  :flat="isSubPage" class="q-mb-sm q-pa-md nice-shadow-6">
                            <div class="" >
                                <HomeCalendar :records="records" />
                            </div>
                        </q-card>
                    </div>
                </div>
            </div>
        </section>
    </q-page>

</template>
<script setup>
	import {  computed, ref } from 'vue';
	
	
	import { useApp } from 'src/composables/app.js';
	
	
	import HomeCalendar from 'src/pages//homecalendar.vue';
	
	const props = defineProps({
		pageName: {
			type: String,
			default: 'home',
		},
		routeName: {
			type: String,
			default: 'home',
		},
		isSubPage: {
			type : Boolean,
			default : false,
		},
	});
	const app = useApp();
	
	const pageReady = ref(true);
	
</script>
<style scoped>
</style>
