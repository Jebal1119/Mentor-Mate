
import { route } from 'quasar/wrappers'
import { createRouter, createMemoryHistory, createWebHistory, createWebHashHistory } from 'vue-router'

import { useAuth } from 'src/composables/auth';

/*
 * If not building with SSR mode, you can
 * directly export the Router instantiation;
 *
 * The function below can be async too; either use
 * async/await or return a Promise which resolves
 * with the Router instance.
 */


function passRouteToProps(route){
	return {
		queryParams: route.query,
		fieldName: route.params.fieldName, 
		fieldValue: route.params.fieldValue
	}
}


let routes = [{
	name: 'main',
	path: '/',
	component: () => import('layouts/MainLayout.vue'),
	children: [
		//Dashboard routes


//arrear routes
		{
			path: '/arrear/:fieldName?/:fieldValue?',
			name: 'arrearlist',
			component: () => import('pages/arrear/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/arrear/view/:id', 
			name: 'arrearview', 
			component: () => import('pages/arrear/view.vue'), 
			props: true 
		},
		{ 
			path: '/arrear/add', 
			name: 'arrearadd', 
			component: () => import('pages/arrear/add.vue'), 
			props: true 
		},
		{ 
			path: '/arrear/edit/:id', 
			name: 'arrearedit', 
			component: () => import('pages/arrear/edit.vue'), 
			props: true 
		},

//attendance routes
		{
			path: '/attendance/:fieldName?/:fieldValue?',
			name: 'attendancelist',
			component: () => import('pages/attendance/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/attendance/view/:id', 
			name: 'attendanceview', 
			component: () => import('pages/attendance/view.vue'), 
			props: true 
		},
		{ 
			path: '/attendance/add', 
			name: 'attendanceadd', 
			component: () => import('pages/attendance/add.vue'), 
			props: true 
		},
		{ 
			path: '/attendance/edit/:id', 
			name: 'attendanceedit', 
			component: () => import('pages/attendance/edit.vue'), 
			props: true 
		},

//certificate routes
		{
			path: '/certificate/:fieldName?/:fieldValue?',
			name: 'certificatelist',
			component: () => import('pages/certificate/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/certificate/view/:id', 
			name: 'certificateview', 
			component: () => import('pages/certificate/view.vue'), 
			props: true 
		},
		{ 
			path: '/certificate/add', 
			name: 'certificateadd', 
			component: () => import('pages/certificate/add.vue'), 
			props: true 
		},
		{ 
			path: '/certificate/edit/:id', 
			name: 'certificateedit', 
			component: () => import('pages/certificate/edit.vue'), 
			props: true 
		},

//facultyallocation routes
		{
			path: '/facultyallocation/:fieldName?/:fieldValue?',
			name: 'facultyallocationlist',
			component: () => import('pages/facultyallocation/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/facultyallocation/view/:id', 
			name: 'facultyallocationview', 
			component: () => import('pages/facultyallocation/view.vue'), 
			props: true 
		},
		{ 
			path: '/facultyallocation/add', 
			name: 'facultyallocationadd', 
			component: () => import('pages/facultyallocation/add.vue'), 
			props: true 
		},
		{ 
			path: '/facultyallocation/edit/:id', 
			name: 'facultyallocationedit', 
			component: () => import('pages/facultyallocation/edit.vue'), 
			props: true 
		},

//hostel routes
		{
			path: '/hostel/:fieldName?/:fieldValue?',
			name: 'hostellist',
			component: () => import('pages/hostel/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/hostel/view/:id', 
			name: 'hostelview', 
			component: () => import('pages/hostel/view.vue'), 
			props: true 
		},
		{ 
			path: '/hostel/add', 
			name: 'hosteladd', 
			component: () => import('pages/hostel/add.vue'), 
			props: true 
		},
		{ 
			path: '/hostel/edit/:id', 
			name: 'hosteledit', 
			component: () => import('pages/hostel/edit.vue'), 
			props: true 
		},

//marks routes
		{
			path: '/marks/:fieldName?/:fieldValue?',
			name: 'markslist',
			component: () => import('pages/marks/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/marks/view/:id', 
			name: 'marksview', 
			component: () => import('pages/marks/view.vue'), 
			props: true 
		},
		{ 
			path: '/marks/add', 
			name: 'marksadd', 
			component: () => import('pages/marks/add.vue'), 
			props: true 
		},
		{ 
			path: '/marks/edit/:id', 
			name: 'marksedit', 
			component: () => import('pages/marks/edit.vue'), 
			props: true 
		},

//mentor routes
		{
			path: '/mentor/:fieldName?/:fieldValue?',
			name: 'mentorlist',
			component: () => import('pages/mentor/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/mentor/view/:id', 
			name: 'mentorview', 
			component: () => import('pages/mentor/view.vue'), 
			props: true 
		},
		{ 
			path: '/mentor/add', 
			name: 'mentoradd', 
			component: () => import('pages/mentor/add.vue'), 
			props: true 
		},
		{ 
			path: '/mentor/edit/:id', 
			name: 'mentoredit', 
			component: () => import('pages/mentor/edit.vue'), 
			props: true 
		},

//parents routes
		{
			path: '/parents/:fieldName?/:fieldValue?',
			name: 'parentslist',
			component: () => import('pages/parents/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/parents/view/:id', 
			name: 'parentsview', 
			component: () => import('pages/parents/view.vue'), 
			props: true 
		},
		{ 
			path: '/parents/add', 
			name: 'parentsadd', 
			component: () => import('pages/parents/add.vue'), 
			props: true 
		},
		{ 
			path: '/parents/edit/:id', 
			name: 'parentsedit', 
			component: () => import('pages/parents/edit.vue'), 
			props: true 
		},

//permissions routes
		{
			path: '/permissions/:fieldName?/:fieldValue?',
			name: 'permissionslist',
			component: () => import('pages/permissions/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/permissions/view/:id', 
			name: 'permissionsview', 
			component: () => import('pages/permissions/view.vue'), 
			props: true 
		},
		{ 
			path: '/permissions/add', 
			name: 'permissionsadd', 
			component: () => import('pages/permissions/add.vue'), 
			props: true 
		},
		{ 
			path: '/permissions/edit/:id', 
			name: 'permissionsedit', 
			component: () => import('pages/permissions/edit.vue'), 
			props: true 
		},

//personaldetails routes
		{
			path: '/personaldetails/:fieldName?/:fieldValue?',
			name: 'personaldetailslist',
			component: () => import('pages/personaldetails/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/personaldetails/view/:id', 
			name: 'personaldetailsview', 
			component: () => import('pages/personaldetails/view.vue'), 
			props: true 
		},
		{ 
			path: '/personaldetails/add', 
			name: 'personaldetailsadd', 
			component: () => import('pages/personaldetails/add.vue'), 
			props: true 
		},
		{ 
			path: '/personaldetails/edit/:id', 
			name: 'personaldetailsedit', 
			component: () => import('pages/personaldetails/edit.vue'), 
			props: true 
		},

//remarks routes
		{
			path: '/remarks/:fieldName?/:fieldValue?',
			name: 'remarkslist',
			component: () => import('pages/remarks/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/remarks/view/:id', 
			name: 'remarksview', 
			component: () => import('pages/remarks/view.vue'), 
			props: true 
		},
		{ 
			path: '/remarks/add', 
			name: 'remarksadd', 
			component: () => import('pages/remarks/add.vue'), 
			props: true 
		},
		{ 
			path: '/remarks/edit/:id', 
			name: 'remarksedit', 
			component: () => import('pages/remarks/edit.vue'), 
			props: true 
		},

//roles routes
		{
			path: '/roles/:fieldName?/:fieldValue?',
			name: 'roleslist',
			component: () => import('pages/roles/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/roles/view/:id', 
			name: 'rolesview', 
			component: () => import('pages/roles/view.vue'), 
			props: true 
		},
		{ 
			path: '/roles/add', 
			name: 'rolesadd', 
			component: () => import('pages/roles/add.vue'), 
			props: true 
		},
		{ 
			path: '/roles/edit/:id', 
			name: 'rolesedit', 
			component: () => import('pages/roles/edit.vue'), 
			props: true 
		},

//skillset routes
		{
			path: '/skillset/:fieldName?/:fieldValue?',
			name: 'skillsetlist',
			component: () => import('pages/skillset/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/skillset/view/:id', 
			name: 'skillsetview', 
			component: () => import('pages/skillset/view.vue'), 
			props: true 
		},
		{ 
			path: '/skillset/add', 
			name: 'skillsetadd', 
			component: () => import('pages/skillset/add.vue'), 
			props: true 
		},
		{ 
			path: '/skillset/edit/:id', 
			name: 'skillsetedit', 
			component: () => import('pages/skillset/edit.vue'), 
			props: true 
		},

//students routes
		{
			path: '/students/:fieldName?/:fieldValue?',
			name: 'studentslist',
			component: () => import('pages/students/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/students/view/:id', 
			name: 'studentsview', 
			component: () => import('pages/students/view.vue'), 
			props: true 
		},
		{ 
			path: '/students/add', 
			name: 'studentsadd', 
			component: () => import('pages/students/add.vue'), 
			props: true 
		},
		{ 
			path: '/students/edit/:id', 
			name: 'studentsedit', 
			component: () => import('pages/students/edit.vue'), 
			props: true 
		},
		{
			path: '/students/my_students/:fieldName?/:fieldValue?',
			name: 'studentsmy_students',
			component: () => import('pages/students/my_students.vue'),
			props: route => passRouteToProps(route)
		},

//user routes
		{
			path: '/user/:fieldName?/:fieldValue?',
			name: 'userlist',
			component: () => import('pages/user/list.vue'),
			props: route => passRouteToProps(route)
		},
		{ 
			path: '/user/view/:id', 
			name: 'userview', 
			component: () => import('pages/user/view.vue'), 
			props: true 
		},
		{ 
			path: '/account/edit', 
			name: 'useraccountedit', 
			component: () => import('pages/account/accountedit.vue'), 
			props: true 
		},
		{ 
			path: '/account', 
			name: 'useraccountview', 
			component: () => import('pages/account/accountview.vue'), 
			props: true 
		},
		{ 
			path: '/user/add', 
			name: 'useradd', 
			component: () => import('pages/user/add.vue'), 
			props: true 
		},
		{ 
			path: '/user/edit/:id', 
			name: 'useredit', 
			component: () => import('pages/user/edit.vue'), 
			props: true 
		},

		
		
		
		

		//Error pages
		{ path:  '/error/forbidden', name: 'forbidden',  component: () => import('pages/errors/forbidden.vue') },
		{ path: '/error/notfound',  name: 'notfound', component: () => import('pages/errors/pagenotfound.vue') }
	],
	
	},
	{ path: '/:catchAll(.*)*', component: () => import('pages/errors/pagenotfound.vue') }
];

export default route(async function () {
  const createHistory = process.env.SERVER
    ? createMemoryHistory
    : (process.env.VUE_ROUTER_MODE == 'history' ? createWebHistory : createWebHashHistory)
	
	const mainRoute = routes.find(x => x.name = "main");
	
	const auth = useAuth();

	
	//get current user data from api on first load
	const { user } = await auth.getUserData();
	if(user){
		const homeRoute = {
			path: '/', 
			alias: '/home', 
			name: 'home', 
			component: () => import('pages/home/home.vue') 
		}
		mainRoute.children.push(homeRoute);
	}
	else{
		const indexRoute = { 
			path: '/',  
			alias: '/home', 
			name: 'index', 
			component: () => import('pages/index/index.vue') 
		}
		mainRoute.children.push(indexRoute);
	}

	const Router = createRouter({
	scrollBehavior(to, from, savedPostion){
		if(savedPostion) return savedPostion;
		return { top:0 }
	},
    routes,
    // Leave this as is and make changes in quasar.conf.js instead!
    // quasar.conf.js -> build -> vueRouterMode
    // quasar.conf.js -> build -> publicPath
    history: createHistory(process.env.VUE_ROUTER_BASE)
  })
  return Router
})

