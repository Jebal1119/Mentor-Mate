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
                                    Add New Certificate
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
                                                    Course Completed 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlcourse_completed" v-model.trim="formData.course_completed"  label="Course Completed" type="text" placeholder="Enter Course Completed"      
                                                    class="" :error="isFieldValid('course_completed')" :error-message="getFieldError('course_completed')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Course Name 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlcourse_name" v-model.trim="formData.course_name"  label="Course Name" type="text" placeholder="Enter Course Name"      
                                                    class="" :error="isFieldValid('course_name')" :error-message="getFieldError('course_name')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Project 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlproject" v-model.trim="formData.project"  label="Project" type="text" placeholder="Enter Project"      
                                                    class="" :error="isFieldValid('project')" :error-message="getFieldError('project')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Project Completed 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlproject_completed" v-model.trim="formData.project_completed"  label="Project Completed" type="text" placeholder="Enter Project Completed"      
                                                    class="" :error="isFieldValid('project_completed')" :error-message="getFieldError('project_completed')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    About Project 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input  ref="ctrlabout_project" rows="5"  v-model="formData.about_project" placeholder="Enter About Project"    type="textarea" :error="isFieldValid('about_project')" :error-message="getFieldError('about_project')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Conference Paper 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlconference_paper" v-model.trim="formData.conference_paper"  label="Conference Paper" type="text" placeholder="Enter Conference Paper"      
                                                    class="" :error="isFieldValid('conference_paper')" :error-message="getFieldError('conference_paper')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Journal Publishes 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrljournal_publishes" v-model.trim="formData.journal_publishes"  label="Journal Publishes" type="text" placeholder="Enter Journal Publishes"      
                                                    class="" :error="isFieldValid('journal_publishes')" :error-message="getFieldError('journal_publishes')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Patent Applied 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlpatent_applied" v-model.trim="formData.patent_applied"  label="Patent Applied" type="text" placeholder="Enter Patent Applied"      
                                                    class="" :error="isFieldValid('patent_applied')" :error-message="getFieldError('patent_applied')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Workshops Seminars 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlworkshops_seminars" v-model.trim="formData.workshops_seminars"  label="Workshops Seminars" type="text" placeholder="Enter Workshops Seminars"      
                                                    class="" :error="isFieldValid('workshops_seminars')" :error-message="getFieldError('workshops_seminars')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Competitions Attended 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input  ref="ctrlcompetitions_attended" rows="5"  v-model="formData.competitions_attended" placeholder="Enter Competitions Attended"    type="textarea" :error="isFieldValid('competitions_attended')" :error-message="getFieldError('competitions_attended')">
                                                    </q-input>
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
	import { required, } from 'src/services/validators';
	import { usePageStore } from 'src/stores/page';
	import { useMeta } from 'quasar';
	import { useApp } from 'src/composables/app';
	import { useAddPage } from 'src/composables/addpage';
	
	const props = defineProps({
		pageName : {
			type : String,
			default : 'certificate',
		},
		pageStoreKey: {
			type: String,
			default: 'CERTIFICATE',
		},
		routeName : {
			type : String,
			default : 'certificateadd',
		},
		apiPath : {
			type : String,
			default : 'certificate/add',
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
				course_completed: "NULL", course_name: "NULL", project: "NULL", project_completed: "NULL", about_project: "", conference_paper: "NULL", journal_publishes: "NULL", patent_applied: "NULL", workshops_seminars: "NULL", competitions_attended: "", 
			})
		},
	});
	const store = usePageStore(props.pageStoreKey);
	const app = useApp();// application state and methods
	
	const formData = reactive({ ...props.pageData });
	
	
	//vuelidate form validation rules
	const rules = computed(() => {
		return {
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
			app.navigateTo(`/certificate`);
		}
	}
	
	const {  saving, pageReady,   } = toRefs(page.state);
	
	const { submitForm, isFieldValid, getFieldError, mapOptionField } = page.methods;
	
	useMeta(() => {
		return {
			//set browser title
			title: "Add New Certificate"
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
