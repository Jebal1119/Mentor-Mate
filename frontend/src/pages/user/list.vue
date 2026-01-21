<template>
    <main class="main-page" id="">
        <template v-if="showHeader">
            <section class="page-section q-pa-md" >
                <div class="container-fluid">
                    <div class="row justify-between items-center q-col-gutter-md">
                        <div  class="col " >
                            <div class=" text-h6 text-primary" >
                                User
                            </div>
                        </div>
                        <div  class="col-md-auto col-12 " >
                            <template v-if="auth.canView('')">
                                <q-btn     outline   :rounded="false"  size=""  color="primary" no-caps  unelevated   :to="`/user/add`" class="full-width"  v-show="auth.user.user_role_id == 3
                                    ">
                                    <q-icon name="add"></q-icon>                                
                                    Add New User 
                                </q-btn>
                            </template>
                        </div>
                        <div  class="col-md-auto col-12 " >
                            <q-input debounce="1000"  placeholder="Search" v-model="filters.search.value" >
                            <template v-slot:append>
                                <q-icon name="search"></q-icon>
                            </template>
                            </q-input>
                        </div>
                        <!--topcardactiontemplates-->
                    </div>
                </div>
            </section>
        </template>
        <section class="page-section " >
            <div class="container-fluid">
                <div class="row q-col-gutter-x-md">
                    <div  class="col comp-grid" >
                        <div class="row q-gutter-sm">
                            <filter-tags :controller="page.filterController" />
                        </div>
                        <div >
                            <template v-if="showBreadcrumbs && pageBreadCrumb.fieldName">
                                <q-card class="q-pa-md q-mb-sm text-bold nice-shadow-6">
                                    <q-breadcrumbs>
                                    <q-breadcrumbs-el icon="arrow_back" class="text-capitalize" :label="pageBreadCrumb.fieldName" to="/user"></q-breadcrumbs-el>
                                    <q-breadcrumbs-el :label="pageBreadCrumb.fieldValue" ></q-breadcrumbs-el>
                                </q-breadcrumbs>
                            </q-card>
                        </template>
                        <div class="row q-col-gutter-x-md justify-start q-col-gutter-sm">
                            <div class="col">
                                <!-- page records template -->
                                <div >
                                    <q-table 
                                    :grid="$q.screen.lt.md"
                                    :flat="$q.screen.gt.md"
                                    table-header-class="text-h4 bg-grey-2"
                                    :bordered="false"
                                    :columns="app.menus.userlistheader" 
                                    :rows="records"
                                    :binary-state-sort="true"
                                    separator="horizontal"
                                    :dense="true"
                                    v-model:selected="selectedItems"
                                    selection="multiple"
                                    row-key="id" 
                                    v-model:pagination="pagination"
                                    hide-bottom
                                    @request="setPagination"
                                    :loading="loading">
                                    <!-- Start of Table Layout -->
                                    <template v-slot:body="props">
                                        <q-tr :class="{selected: isCurrentRecord(props.row)}" :props="props">
                                            <q-td auto-width>
                                                <q-checkbox dense v-model="props.selected"></q-checkbox>
                                            </q-td>
                                            <q-td auto-width key="masterdetailbtn" :props="props">
                                                <q-btn @click="setCurrentRecord(props.row)" flat padding="xs" color="primary" no-caps  icon="more_vert">
                                                </q-btn>
                                            </q-td>
                                            <q-td  key="username" :props="props">
                                                <span class="table-inlined-edit">{{ props.row.username }}</span>
                                                <inline-edit v-model="props.row.username" save-icon="check_circle" cancel-icon="close" :url="`user/edit/${ props.row.id }`" field-name="username" field-label="Username" title="Enter Username">
                                                <q-input   ref="listctrlusername" v-model.trim="props.row.username"  label=""  placeholder=""      
                                                class="" >
                                                </q-input>
                                                </inline-edit>
                                            </q-td>
                                            <q-td  key="email" :props="props">
                                                <q-btn padding="xs"  outline  flat :rounded="false"  size=""  color="primary"  no-caps  unelevated   type="a" :href="`mailto:${props.row.email}`">{{ props.row.email }}</q-btn>
                                            </q-td>
                                            <q-td  key="telephone" :props="props">
                                                <q-btn padding="xs"  outline  flat :rounded="false"  size=""  color="primary"  no-caps  unelevated   type="a" :href="`tel:${props.row.telephone}`">{{ props.row.telephone }}</q-btn>
                                            </q-td>
                                            <q-td  key="photo" :props="props">
                                                <image-viewer image-size="small" image-preview-size="large" :src="props.row.photo" width="30px" height="30px" :num-display="1">
                                                </image-viewer>
                                            </q-td>
                                            <q-td  key="user_role_id" :props="props">
                                                <span class="table-inlined-edit">{{ props.row.user_role_id }}</span>
                                                <inline-edit v-model="props.row.user_role_id" save-icon="check_circle" cancel-icon="close" max="-1" multiple="false" :url="`user/edit/${ props.row.id }`" field-name="user_role_id" field-label="User Role Id" title="Select a value ...">
                                                <api-data-source   api-path="components_data/role_id_option_list"  v-slot="req">
                                                    <nice-select     :loading="req.loading"   ref="listctrluser_role_id" v-model="props.row.user_role_id" :options="req.response" label=""  >
                                                    </nice-select>  
                                                </api-data-source>
                                                </inline-edit>
                                            </q-td>
                                            <q-td  key="parent_id" :props="props">
                                                <span class="table-inlined-edit">{{ props.row.parent_id }}</span>
                                                <inline-edit v-model="props.row.parent_id" save-icon="check_circle" cancel-icon="close" max="-1" multiple="false" :url="`user/edit/${ props.row.id }`" field-name="parent_id" field-label="Parent Id" title="Select a value ...">
                                                <api-data-source   api-path="components_data/parent_id_option_list_3"  v-slot="req">
                                                    <nice-select     :loading="req.loading"   ref="listctrlparent_id" v-model="props.row.parent_id" :options="req.response" label=""  >
                                                    </nice-select>  
                                                </api-data-source>
                                                </inline-edit>
                                            </q-td>
                                            <q-td  key="student_id" :props="props">
                                                <span class="table-inlined-edit">{{ props.row.student_id }}</span>
                                                <inline-edit v-model="props.row.student_id" save-icon="check_circle" cancel-icon="close" max="-1" multiple="false" :url="`user/edit/${ props.row.id }`" field-name="student_id" field-label="Student Id" title="Select a value ...">
                                                <api-data-source   api-path="components_data/student_id_option_list_2"  v-slot="req">
                                                    <nice-select     :loading="req.loading"   ref="listctrlstudent_id" v-model="props.row.student_id" :options="req.response" label=""  >
                                                    </nice-select>  
                                                </api-data-source>
                                                </inline-edit>
                                            </q-td>
                                            <q-td  key="mentor_id" :props="props">
                                                <span class="table-inlined-edit">{{ props.row.mentor_id }}</span>
                                                <inline-edit v-model="props.row.mentor_id" save-icon="check_circle" cancel-icon="close" max="-1" multiple="false" :url="`user/edit/${ props.row.id }`" field-name="mentor_id" field-label="Mentor Id" title="Select a value ...">
                                                <api-data-source   api-path="components_data/mentor_id_option_list_2"  v-slot="req">
                                                    <nice-select     :loading="req.loading"   ref="listctrlmentor_id" v-model="props.row.mentor_id" :options="req.response" label=""  >
                                                    </nice-select>  
                                                </api-data-source>
                                                </inline-edit>
                                            </q-td>
                                            <q-td key="btnactions" :props="props" >
                                                <div class="row justify-around">
                                                    <template v-if="auth.canView('user')">
                                                        <div><q-btn icon="visibility"   outline  :rounded="false"  no-caps  unelevated   padding="xs" color="primary"   :to="`/user/view/${props.row.id}`">
                                                        </q-btn></div>
                                                    </template>
                                                    <template v-if="auth.canView('user')">
                                                        <div><q-btn icon="edit"   outline  :rounded="false"  no-caps  unelevated   padding="xs" color="positive"   :to="`/user/edit/${props.row.id}`">
                                                        </q-btn></div>
                                                    </template>
                                                    <template v-if="auth.canView('user')">
                                                        <div><q-btn icon="delete_sweep"   outline  :rounded="false"  no-caps  unelevated   padding="xs" color="negative"   @click="deleteItem(props.row.id)">
                                                        </q-btn></div>
                                                    </template>
                                                </div>
                                            </q-td>
                                        </q-tr>
                                    </template>
                                    <!-- End of Table Layout-->
                                    <!-- Start of Mobile Grid Layout-->
                                    <template v-slot:item="props">
                                        <div class="q-pa-xs col-xs-12 col-sm-6 col-md-4 col-lg-3 grid-style-transition" :style="props.selected ? 'transform: scale(0.95);' : ''">
                                            <q-card bordered  :flat="isSubPage" class="q-pa-md nice-shadow-6">
                                                <q-card-section>
                                                    <q-btn @click="setCurrentRecord(props.row)" flat padding="xs" color="primary" no-caps  icon="more_vert">
                                                    </q-btn>
                                                    <div class="row q-py-sm q-col-gutter-md justify-content-between">
                                                        <div class="col-auto text-caption">
                                                            Username
                                                        </div>
                                                        <div class="col text-right">
                                                            <span class="table-inlined-edit">{{ props.row.username }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="row q-py-sm q-col-gutter-md justify-content-between">
                                                        <div class="col-auto text-caption">
                                                            Email
                                                        </div>
                                                        <div class="col text-right">
                                                            <q-btn padding="xs"  outline  flat :rounded="false"  size=""  color="primary"  no-caps  unelevated   type="a" :href="`mailto:${props.row.email}`">{{ props.row.email }}</q-btn>
                                                        </div>
                                                    </div>
                                                    <div class="row q-py-sm q-col-gutter-md justify-content-between">
                                                        <div class="col-auto text-caption">
                                                            Telephone
                                                        </div>
                                                        <div class="col text-right">
                                                            <q-btn padding="xs"  outline  flat :rounded="false"  size=""  color="primary"  no-caps  unelevated   type="a" :href="`tel:${props.row.telephone}`">{{ props.row.telephone }}</q-btn>
                                                        </div>
                                                    </div>
                                                    <div class="row q-py-sm q-col-gutter-md justify-content-between">
                                                        <div class="col-auto text-caption">
                                                            Photo
                                                        </div>
                                                        <div class="col text-right">
                                                            <image-viewer image-size="small" image-preview-size="large" :src="props.row.photo" width="30px" height="30px" :num-display="1">
                                                            </image-viewer>
                                                        </div>
                                                    </div>
                                                    <div class="row q-py-sm q-col-gutter-md justify-content-between">
                                                        <div class="col-auto text-caption">
                                                            User Role Id
                                                        </div>
                                                        <div class="col text-right">
                                                            <span class="table-inlined-edit">{{ props.row.user_role_id }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="row q-py-sm q-col-gutter-md justify-content-between">
                                                        <div class="col-auto text-caption">
                                                            Parent Id
                                                        </div>
                                                        <div class="col text-right">
                                                            <span class="table-inlined-edit">{{ props.row.parent_id }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="row q-py-sm q-col-gutter-md justify-content-between">
                                                        <div class="col-auto text-caption">
                                                            Student Id
                                                        </div>
                                                        <div class="col text-right">
                                                            <span class="table-inlined-edit">{{ props.row.student_id }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="row q-py-sm q-col-gutter-md justify-content-between">
                                                        <div class="col-auto text-caption">
                                                            Mentor Id
                                                        </div>
                                                        <div class="col text-right">
                                                            <span class="table-inlined-edit">{{ props.row.mentor_id }}</span>
                                                        </div>
                                                    </div>
                                                </q-card-section>
                                                <q-separator></q-separator>
                                                <div class="row justify-between">
                                                    <div class="q-pa-sm"><q-checkbox  dense v-model="props.selected"></q-checkbox></div>
                                                    <q-card-actions >
                                                        <div class="row justify-around">
                                                            <template v-if="auth.canView('user')">
                                                                <div><q-btn icon="visibility"   outline  :rounded="false"  no-caps  unelevated   padding="xs" color="primary"   :to="`/user/view/${props.row.id}`">
                                                                </q-btn></div>
                                                            </template>
                                                            <template v-if="auth.canView('user')">
                                                                <div><q-btn icon="edit"   outline  :rounded="false"  no-caps  unelevated   padding="xs" color="positive"   :to="`/user/edit/${props.row.id}`">
                                                                </q-btn></div>
                                                            </template>
                                                            <template v-if="auth.canView('user')">
                                                                <div><q-btn icon="delete_sweep"   outline  :rounded="false"  no-caps  unelevated   padding="xs" color="negative"   @click="deleteItem(props.row.id)">
                                                                </q-btn></div>
                                                            </template>
                                                        </div>
                                                    </q-card-actions>
                                                </div>
                                            </q-card>
                                        </div>
                                    </template>
                                    <!-- End of Mobile Grid Layout-->
                                    </q-table>
                                    <div class="row justify-center">
                                        <q-td></q-td>
                                    </div>
                                </div>
                                <!-- page loading indicator template -->
                                <template v-if="loading">
                                    <q-inner-loading :showing="loading">
                                        <q-spinner color="primary" size="30px"> 
                                        </q-spinner>
                                    </q-inner-loading>
                                </template>
                                <!-- page empty record template -->
                                <template v-if="pageReady && !records.length">
                                    <q-card :flat="$q.screen.gt.md">
                                        <q-card-section>
                                            <div class="text-grey text-h6 text-center">
                                                No record found
                                            </div>
                                        </q-card-section>
                                    </q-card>
                                </template>
                                <!-- page footer template-->
                                <template v-if="showFooter">
                                    <div class="">
                                        <div  v-show="pageReady">
                                            <div class="row items-center justify-between">
                                                <div class="row items-center q-col-gutter-md">
                                                    <template v-if="auth.canView('user')">
                                                        <div>
                                                            <q-btn round flat  outline  no-caps  unelevated   color="negative" @click="deleteItem(selectedItems)" v-if="selectedItems.length" icon="delete_sweep" class="q-my-xs" title="Delete Selected">
                                                                <q-tooltip>Delete Selected Items</q-tooltip>
                                                            </q-btn>
                                                        </div>
                                                    </template>
                                                    <div>
                                                        <q-btn v-if="exportButton"  outline   :rounded="false"  no-caps  unelevated   color="accent" class="q-my-xs" @click="exportPage()" label=""  title="Export" icon="print">
                                                        </q-btn>
                                                    </div>
                                                    <template v-if="auth.canView('user')">
                                                        <div>
                                                            <import-data label="Select a file to import" ref="dataimport" upload-path="user/importdata" @importComplete="importComplete">
                                                            <q-btn class="q-my-xs" @click="$refs.dataimport.openDialog()" icon="import_export"  outline   :rounded="false"  no-caps  unelevated   color="accent" label="Import Data" >
                                                            </q-btn>
                                                            </import-data>
                                                        </div>
                                                    </template>
                                                </div>
                                                <div v-if="paginate && totalRecords > 0" class="row  items-center justify-between">
                                                    <div class="col-auto">
                                                        <q-chip square>Records {{recordsPosition}} of {{totalRecords}}</q-chip>
                                                    </div>
                                                    <div v-if="totalPages > 1">
                                                        <q-pagination  color="primary"  v-model="pagination.page" :direction-links="true" :boundary-links="true" :max-pages="5" :boundary-numbers="true" :max="totalPages"></q-pagination>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <!-- Detal Page Column -->
                            <div class="col-12" v-if="currentRecord && !isSubPage">
                                <q-card bordered  :flat="isSubPage" class=" nice-shadow-6">
                                    <component :is="masterDetailPage" :scroll-into-view="true"></component>
                                </q-card>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
</template>
<script setup>
	import { defineAsyncComponent, computed, ref, toRefs } from 'vue';
	import { useMeta } from 'quasar';
	import { useApp } from 'src/composables/app';
	import { useAuth } from 'src/composables/auth';
	import { useListPage } from 'src/composables/listpage';
	import { usePageStore } from 'src/stores/page';
	
	const props = defineProps({
		primaryKey : {
			type : String,
			default : 'id',
		},
		pageStoreKey: {
			type: String,
			default: 'USER',
		},
		pageName : {
			type : String,
			default : 'user',
		},
		routeName : {
			type : String,
			default : 'userlist',
		},
		apiPath : {
			type : String,
			default : 'user/index',
		},
		autoLoad: {
			type: Boolean,
			default: true,
		},
		enableCache: {
			type: Boolean,
			default: false,
		},
		paginate: {
			type: Boolean,
			default: true,
		},
		scrollIntoView: {
			type: Boolean,
			default: true,
		},
		isSubPage: {
			type: Boolean,
			default: false,
		},
		showHeader: {
			type: Boolean,
			default: true,
		},
		showFooter: {
			type: Boolean,
			default: true,
		},
		showBreadcrumbs: {
			type: Boolean,
			default: true,
		},
		exportButton: {
			type: Boolean,
			default: true,
		},
		importButton: {
			type: Boolean,
			default: true,
		},
		multiCheckbox: {
			type: Boolean,
			default: true,
		},
		mergeRecords: {
			type: Boolean,
			default: false,
		},
		page: {
			type: Number,
			default: 1,
		},
		limit: {
			type: Number,
			default: 100,
		},
		search: {
			type: String,
			default: '',
		},
		fieldName: null,
		fieldValue: null,
		queryParams: { 
			type: Object,
			default: () => ({})
		},
		sortBy: {
			type: String,
			default: '',
		},
		sortType: {
			type: String,
			default: 'desc', //desc or asc
		},
		emptyRecordMsg: {
			type: String,
			default: "No record found",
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
		exportFormats: {
			type: Array,
			default: () => ['print','pdf','excel','csv'],
		},
	});
	
	const app = useApp();
	const auth = useAuth();
	
	const defaultStoreState = {
		filters: {
			search: {
				tag: "Search",
				value: '',
				valueType: 'single',
				options: [],
			}
		},
		pagination: {
			page: props.page,
			rowsPerPage: props.limit,
			rowsNumber: 0,
			sortBy: props.sortBy,
			descending: props.sortType == 'desc'
		},
		primaryKey: props.primaryKey
	}
	const store = usePageStore(props.pageStoreKey,  defaultStoreState);
	
	// page hooks where logics resides
	const page = useListPage({ store, props });
	
	const {records, filters, currentRecord, totalRecords,  selectedItems, expandedRows, pagination,} = toRefs(store.state);
	const { pageReady, loading, } = toRefs(page.state);
	
	const {  pageBreadCrumb,   totalPages, recordsPosition, } = page.computedProps;
	
	//page methods
	const { load,    exportPage,  setPagination, deleteItem, setCurrentRecord, isCurrentRecord,   importComplete,  } = page.methods;
	
	const pageTitle = computed({
		get: function () {
			return "User"
		}
	});
	const masterDetailPage = computed(() => defineAsyncComponent(() => import("./detail-pages.vue")));
	
	useMeta(() => {
		return {
			title: pageTitle.value //set browser title
		}
	});
</script>
<style scoped>
</style>
