<template>
    <main class="main-page" id="">
        <template v-if="pageReady">
            <template v-if="showHeader">
                <section class="page-section q-pa-md" >
                    <div class="container">
                        <div class="row justify-between items-center q-col-gutter-md">
                            <div  v-if="!isSubPage"  class="col-auto " >
                                <q-btn @click="$router.go(-1)"     outline  flat :rounded="false"  size=""  color="primary"  no-caps  unelevated   class="" >
                                    <q-icon name="arrow_back"></q-icon>                             
                                </q-btn>
                            </div>
                            <div  class="col " >
                                <div class=" text-h6 text-primary" >
                                    Student Details
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </template>
            <section class="page-section " >
                <div class="container">
                    <div class="row q-col-gutter-x-md">
                        <div  class="col comp-grid" >
                            <div >
                                <div class="row q-col-gutter-x-md ">
                                    <div class="col">
                                        <div class="q-pa-md">
                                            <div class="q-mb-3 row justify-start q-col-gutter-sm">
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Id</div>
                                                                <div class="text-bold">{{ item.id }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Name</div>
                                                                <div class="text-bold">{{ item.name }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Register Number</div>
                                                                <div class="text-bold">{{ item.register_number }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Department</div>
                                                                <div class="text-bold">{{ item.department }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Specialization</div>
                                                                <div class="text-bold">{{ item.specialization }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Batch Number</div>
                                                                <div class="text-bold">{{ item.batch_number }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Hostel</div>
                                                                <div class="text-bold">{{ item.hostel }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Cgpa</div>
                                                                <div class="text-bold">{{ item.cgpa }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Parent Id</div>
                                                                <div class="text-bold">{{ item.parent_id }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Mentor Id</div>
                                                                <div class="text-bold">{{ item.mentor_id }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                                <div class="col-12">
                                                    <q-card bordered  class="q-pa-md nice-shadow-6">
                                                        <div class="row q-col-gutter-x-md items-center">
                                                            <div class="col">
                                                                <div class="text-grey text-weight-medium mb-1">Student Id</div>
                                                                <div class="text-bold">{{ item.student_id }}</div>
                                                            </div>
                                                        </div>
                                                    </q-card>
                                                </div>
                                            </div>
                                            <div  class=" row q-col-gutter-xs justify-start q-ma-md">
                                                <template v-if="auth.canView('')">
                                                    <div><q-btn icon="edit" label="Edit"  outline  :rounded="false"  no-caps  unelevated   padding="xs" color="positive" title="Edit"  @click="app.openPageDialog({ page:'students/edit', url: `/students/edit/${item.id}` , closeBtn: true })">
                                                    </q-btn></div>
                                                </template>
                                                <template v-if="auth.canView('')">
                                                    <div><q-btn icon="delete_sweep" label="Delete"  outline  :rounded="false"  no-caps  unelevated   padding="xs" color="negative" title="Delete"  @click="deleteItem(item.id)">
                                                    </q-btn></div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Detal Page Column -->
                                    <div class="col-12" v-if="currentRecord && !isSubPage">
                                        <q-card bordered  :flat="isSubPage" class="q-my-md nice-shadow-6">
                                            <component :is="masterDetailPage" :scroll-into-view="false"></component>
                                        </q-card>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </template>
        <template v-if="loading">
            <div style="min-height:200px" class="q-pa-sm text-center relative-position">
                <q-inner-loading color="primary" label="Loading..." showing></q-inner-loading>
            </div>
        </template>
    </main>
</template>
<script setup>
	import { defineAsyncComponent, computed, ref, toRefs, onMounted } from 'vue';
	import { useMeta } from 'quasar';
	import { useApp } from 'src/composables/app.js';
	import { useAuth } from 'src/composables/auth';
	import { useViewPage } from 'src/composables/viewpage.js';
	import { usePageStore } from 'src/stores/page';
	
	const props = defineProps({
		id: [String, Number],
		primaryKey: {
			type: String,
			default: 'id',
		},
		pageStoreKey: {
			type: String,
			default: 'STUDENTS',
		},
		pageName: {
			type: String,
			default: 'students',
		},
		routeName: {
			type: String,
			default: 'studentsview',
		},
		apiPath: {
			type: String,
			default: 'students/view',
		},
		autoLoad: {
			type: Boolean,
			default: true,
		},
		exportButton: {
			type: Boolean,
			default: true,
		},
		scrollIntoView: {
			type: Boolean,
			default: true,
		},
		isSubPage: {
			type : Boolean,
			default : false,
		},
		showHeader: {
			type: Boolean,
			default: true,
		},
		showFooter: {
			type: Boolean,
			default: true,
		},
		titleBeforeDelete: {
			type: String,
			default: "Delete record",
		},
		msgBeforeDelete: {
			type: String,
			default: "Are you sure you want to delete this record?",
		},
		msgAfterDelete: {
			type: String,
			default: "Record deleted successfully",
		},
	});
	
	const store = usePageStore(props.pageStoreKey);
	const app = useApp(props);
	const auth = useAuth();
	
	const page = useViewPage({store, props}); // where page logics resides
	
	const {  currentRecord } = toRefs(store.state);
	const { loading, pageReady } = toRefs(page.state);
	const item = currentRecord;
	
	const  { load, deleteItem,    } = page.methods;
	
	const masterDetailPage = computed(() => defineAsyncComponent(() => import("./detail-pages.vue")));
	
	useMeta(() => {
		return {
			//set browser title
			title: "Student Details"
		}
	});
	
	onMounted(()=>{ 
	});
</script>
<style scoped>
</style>
