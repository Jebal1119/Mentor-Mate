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
                                    Add New Student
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
                                <q-form ref="observer" @submit.prevent="submitForm()">
                                <q-card bordered  :flat="isSubPage" class="q-pa-md nice-shadow-6">
                                    <div class="row q-col-gutter-x-md">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Name 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlname" v-model.trim="formData.name"  label="Name" type="text" placeholder="Enter Name"      
                                                    class="" :error="isFieldValid('name')" :error-message="getFieldError('name')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Register Number 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlregister_number" v-model.trim="formData.register_number"  label="Register Number" type="text" placeholder="Enter Register Number"      
                                                    class="" :error="isFieldValid('register_number')" :error-message="getFieldError('register_number')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Department 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrldepartment" v-model.trim="formData.department"  label="Department" type="text" placeholder="Enter Department"      
                                                    class="" :error="isFieldValid('department')" :error-message="getFieldError('department')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Specialization 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlspecialization" v-model.trim="formData.specialization"  label="Specialization" type="text" placeholder="Enter Specialization"      
                                                    class="" :error="isFieldValid('specialization')" :error-message="getFieldError('specialization')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Batch Number 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlbatch_number" v-model.trim="formData.batch_number"  label="Batch Number" type="number" placeholder="Enter Batch Number"   step="any"    
                                                    class="" :error="isFieldValid('batch_number')" :error-message="getFieldError('batch_number')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Hostel 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlhostel" v-model.trim="formData.hostel"  label="Hostel" type="text" placeholder="Enter Hostel"      
                                                    class="" :error="isFieldValid('hostel')" :error-message="getFieldError('hostel')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Cgpa 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlcgpa" v-model.trim="formData.cgpa"  label="Cgpa" type="number" placeholder="Enter Cgpa"   step="0.1"    
                                                    class="" :error="isFieldValid('cgpa')" :error-message="getFieldError('cgpa')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Parent Id 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <api-data-source @loaded="response => mapOptionField(response, 'parent_id')"  api-path="components_data/parent_id_option_list_2"  v-slot="req">
                                                        <nice-select     :loading="req.loading"   ref="ctrlparent_id" v-model="formData.parent_id" :options="req.response" label="Parent Id"  :error="isFieldValid('parent_id')" :error-message="getFieldError('parent_id')">
                                                        </nice-select>  
                                                    </api-data-source>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Mentor Id 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <api-data-source @loaded="response => mapOptionField(response, 'mentor_id')"  api-path="components_data/mentor_id_option_list"  v-slot="req">
                                                        <nice-select     :loading="req.loading"   ref="ctrlmentor_id" v-model="formData.mentor_id" :options="req.response" label="Mentor Id"  :error="isFieldValid('mentor_id')" :error-message="getFieldError('mentor_id')">
                                                        </nice-select>  
                                                    </api-data-source>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Student Id 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <nice-select use-input  api-path="components_data/student_id_option_list_2"  ref="ctrlstudent_id"  v-model="formData.student_id" label="Student Id"  :error="isFieldValid('student_id')" :error-message="getFieldError('student_id')">
                                                    </nice-select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="showSubmitButton" class="text-center q-my-md">
                                        <q-btn type="submit"  outline   :rounded="false"  color="primary"  no-caps  unelevated    icon-right="send" :loading="saving">
                                            {{ submitButtonLabel }}
                                            <template v-slot:loading>
                                                <q-spinner-oval />
                                            </template>
                                        </q-btn>
                                    </div>
                                </q-card>
                                </q-form>
                                <slot :submit="submitForm" :saving="saving"></slot>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </template>
    </main>
</template>
<script setup>
	import {  computed, ref, reactive, toRefs, onMounted } from 'vue';
	import { required, numeric, } from 'src/services/validators';
	import { usePageStore } from 'src/stores/page';
	import { useMeta } from 'quasar';
	import { useApp } from 'src/composables/app';
	import { useAddPage } from 'src/composables/addpage';
	
	const props = defineProps({
		pageName : {
			type : String,
			default : 'students',
		},
		pageStoreKey: {
			type: String,
			default: 'STUDENTS',
		},
		routeName : {
			type : String,
			default : 'studentsadd',
		},
		apiPath : {
			type : String,
			default : 'students/add',
		},
		submitButtonLabel: {
			type: String,
			default: "Submit",
		},
		formValidationError: {
			type: String,
			default: "Form is invalid",
		},
		formValidationMsg: {
			type: String,
			default: "Please complete the form",
		},
		msgTitle: {
			type: String,
			default: "Create Record",
		},
		msgAfterSave: {
			type: String,
			default: "Record added successfully",
		},
		msgBeforeSave: {
			type: String,
			default: "",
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
		pageData: { // use to set formData default values from another page
			type: Object,
			default: () => ({
				name: "NULL", register_number: "NULL", department: "NULL", specialization: "NULL", batch_number: "NULL", hostel: "NULL", cgpa: "NULL", parent_id: "", mentor_id: "", student_id: "", 
			})
		},
	});
	const store = usePageStore(props.pageStoreKey);
	const app = useApp();// application state and methods
	
	const formData = reactive({ ...props.pageData });
	
	
	//vuelidate form validation rules
	const rules = computed(() => {
		return {
			batch_number: { numeric },
		cgpa: { numeric }
		}
	});
	
	const page = useAddPage({ store, props, formData, rules, beforeSubmit, afterSubmit });// page form hook
	
	//event raised before form submit
	function beforeSubmit(){
		return true;
	}
	//event raised after form submit
	function afterSubmit(response) {
		app.flashMsg(props.msgTitle, props.msgAfterSave);
		page.setFormDefaultValues(); // reset form data
		if(app.isDialogOpen()){
			app.closeDialogs(); // if page is open as dialog, close dialog
		}
		else if(props.redirect){
			app.navigateTo(`/students`);
		}
	}
	
	const {  saving, pageReady,   } = toRefs(page.state);
	
	const { submitForm, isFieldValid, getFieldError, mapOptionField } = page.methods;
	
	useMeta(() => {
		return {
			//set browser title
			title: "Add New Student"
		}
	});
	
	onMounted(()=>{ 
	});
	
	// expose page object for other components access
	defineExpose({
		page
	});
</script>
<style scoped>
</style>
