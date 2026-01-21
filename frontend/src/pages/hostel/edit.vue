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
                                    Edit Hostel
                                </div>
                            </div>
                            <!--topcardactiontemplates-->
                        </div>
                    </div>
                </section>
            </template>
            <section class="page-section " >
                <div class="container">
                    <div class="row q-col-gutter-x-md">
                        <div  class="col-md-9 col-12 comp-grid" >
                            <div >
                                <q-card bordered  :flat="isSubPage" class="q-pa-md nice-shadow-6">
                                    <q-form ref="observer"  @submit.prevent="submitForm()">
                                    <!--[form-content-start]-->
                                    <div class="row q-col-gutter-x-md">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Hostel Name 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlhostel_name" v-model.trim="formData.hostel_name"  label="Hostel Name" type="text" placeholder="Enter Hostel Name"      
                                                    class="" :error="isFieldValid('hostel_name')" :error-message="getFieldError('hostel_name')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Room Number 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlroom_number" v-model.trim="formData.room_number"  label="Room Number" type="text" placeholder="Enter Room Number"      
                                                    class="" :error="isFieldValid('room_number')" :error-message="getFieldError('room_number')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Roomate 1 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input  ref="ctrlroomate_1" rows="5"  v-model="formData.roomate_1" placeholder="Enter Roomate 1"    type="textarea" :error="isFieldValid('roomate_1')" :error-message="getFieldError('roomate_1')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Roomate 2 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input  ref="ctrlroomate_2" rows="5"  v-model="formData.roomate_2" placeholder="Enter Roomate 2"    type="textarea" :error="isFieldValid('roomate_2')" :error-message="getFieldError('roomate_2')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Roomate 3 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input  ref="ctrlroomate_3" rows="5"  v-model="formData.roomate_3" placeholder="Enter Roomate 3"    type="textarea" :error="isFieldValid('roomate_3')" :error-message="getFieldError('roomate_3')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Roomate 4 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input  ref="ctrlroomate_4" rows="5"  v-model="formData.roomate_4" placeholder="Enter Roomate 4"    type="textarea" :error="isFieldValid('roomate_4')" :error-message="getFieldError('roomate_4')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--[form-content-end]-->
                                    <div v-if="showSubmitButton" class="text-center q-my-md">
                                        <q-btn  outline   :rounded="false"  color="primary"  no-caps  unelevated   type="submit" icon-right="send" :loading="saving">
                                            {{ submitButtonLabel }}
                                            <template v-slot:loading>
                                                <q-spinner-oval />
                                            </template>
                                        </q-btn>
                                    </div>
                                    </q-form>
                                    <slot :submit="submitForm" :saving="saving"></slot>
                                </q-card>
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
	import {  computed, ref, reactive, toRefs, onMounted } from 'vue';
	import { required, } from 'src/services/validators';
	import { useMeta } from 'quasar';
	import { useApp } from 'src/composables/app';
	import { useEditPage } from 'src/composables/editpage';
	import { usePageStore } from 'src/stores/page';
	
	const props = defineProps({
		id: [String, Number],
		pageName: {
			type: String,
			default: 'hostel',
		},
		pageStoreKey: {
			type: String,
			default: 'HOSTEL',
		},
		routeName: {
			type: String,
			default: 'hosteledit',
		},
		pagePath: {
			type : String,
			default : 'hostel/edit',
		},
		apiPath: {
			type: String,
			default: 'hostel/edit',
		},
		submitButtonLabel: {
			type: String,
			default: "Update",
		},
		msgTitle: {
			type: String,
			default: "Update Record",
		},
		msgBeforeSave: {
			type: String,
			default: "",
		},
		msgAfterSave: {
			type: String,
			default: "Record updated successfully",
		},
		formValidationError: {
			type: String,
			default: "Form is invalid",
		},
		formValidationMsg: {
			type: String,
			default: "Please complete the form",
		},
		showHeader: {
			type: Boolean,
			default: true,
		},
		showSubmitButton: {
			type: Boolean,
			default: true,
		},
		redirect: {
			type : Boolean,
			default : true,
		},
		isSubPage: {
			type : Boolean,
			default : false,
		},
	});
	
	const store = usePageStore(props.pageStoreKey);
	const app = useApp();
	
	const formDefaultValues = Object.assign({
		hostel_name: "NULL", room_number: "NULL", roomate_1: "", roomate_2: "", roomate_3: "", roomate_4: "", 
	}, props.pageData);
	
	const formData = reactive({ ...formDefaultValues });
	
	//event raised after form submit
	function afterSubmit(response) {
		app.flashMsg(props.msgTitle, props.msgAfterSave);
		if(app.isDialogOpen()){
			app.closeDialogs(); // if page is open as dialog, close dialog
		}
		else if(props.redirect){
			app.navigateTo(`/hostel`);
		}
	}
	
	//vuelidate form validation rules
	const rules = computed(() => {
		return {
		}
	});
	
	const page = useEditPage({ store, props, formData, rules, afterSubmit });
	
	const {  saving, loading, pageReady,   } = toRefs(page.state);
	
	const {  currentRecord: editRecord } = toRefs(store.state);
	
	const { load, submitForm, isFieldValid, getFieldError,  } = page.methods;
	
	useMeta(() => {
		return {
			//set browser title
			title: "Edit Hostel"
		}
	});
	
	onMounted(()=>{ 
	});
</script>
<style scoped>
</style>
