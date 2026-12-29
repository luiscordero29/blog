import gulp from 'gulp';
import * as dartSass from 'sass';
import gulpSass from 'gulp-sass';
import minifyCSS from'gulp-clean-css';
import concat from'gulp-concat';
import sourcemaps from'gulp-sourcemaps';
import livereload from'gulp-livereload';
import uglify from'gulp-uglify';
import rename from'gulp-rename';
import autoprefixer from'gulp-autoprefixer';
import copy from 'gulp-copy';

const sass      = gulpSass(dartSass);
const distPath  = './public';
const theme     = 'admin';
const srcPath   = './resources/' + theme;

export function fonts() {
	gulp.src(['node_modules/bootstrap-icons/font/fonts/**'])
		.pipe(copy(distPath + '/assets/css/'+ theme +'/fonts', { prefix: 4 }));
	return gulp.src(['node_modules/@fortawesome/fontawesome-free/webfonts/**'])
		.pipe(copy(distPath + '/assets/css/webfonts/'+ theme +'/', { prefix: 4 }));
};

export function jsDemo() {
	return gulp.src(srcPath + '/js/demo/*')
		.pipe(copy(distPath + '/assets/js/demo/'+ theme +'/', { prefix: 4 }))
		.pipe(livereload());
};

export function jsVendor() {
  return gulp.src([
			'node_modules/pace-js/pace.min.js',
			'node_modules/jquery/dist/jquery.min.js',
			'node_modules/jquery-ui-dist/jquery-ui.min.js',
			'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js',
			'node_modules/perfect-scrollbar/dist/perfect-scrollbar.min.js',
			'node_modules/js-cookie/dist/js.cookie.js'
		])
		.pipe(sourcemaps.init())
		.pipe(concat('vendor.min.js'))
		.pipe(sourcemaps.write())
		.pipe(gulp.dest(distPath + '/assets/js/'+ theme +'/'))
		.pipe(livereload())
};

export function jsApp() {
	return gulp.src([
			srcPath + '/js/app.js',
		])
		.pipe(uglify())
    .pipe(rename('app.min.js'))  
		.pipe(gulp.dest(distPath + '/assets/js/'+ theme +'/'))
		.pipe(livereload())
};

export function plugins() {
	return gulp.src([
  	'node_modules/@fortawesome/**',
  	'node_modules/@fullcalendar/**',
		'node_modules/@highlightjs/**',
		'node_modules/angular/**',
		'node_modules/angular-ui-bootstrap/**',
		'node_modules/angular-ui-router/**',
  	'node_modules/animate.css/**',
		'node_modules/apexcharts/**',
		'node_modules/blueimp-file-upload/**',
		'node_modules/blueimp-gallery/**',
		'node_modules/blueimp-canvas-to-blob/**',
		'node_modules/blueimp-load-image/**',
		'node_modules/blueimp-tmpl/**',
  	'node_modules/bootstrap/**',
		'node_modules/bootstrap-datepicker/**',
		'node_modules/bootstrap-daterangepicker/**',
		'node_modules/bootstrap-datetime-picker/**',
  	'node_modules/bootstrap-icons/**',
		'node_modules/bootstrap-social/**',
		'node_modules/bootstrap-timepicker/**',
		'node_modules/bootstrap3-wysihtml5-bower/**',
		'node_modules/bootstrap-slider/**',
		'node_modules/chart.js/**',
		'node_modules/clipboard/**',
		'node_modules/datatables.net/**',
		'node_modules/datatables.net-autofill/**',
		'node_modules/datatables.net-autofill-bs5/**',
		'node_modules/datatables.net-bs5/**',
		'node_modules/datatables.net-buttons/**',
		'node_modules/datatables.net-buttons-bs5/**',
		'node_modules/datatables.net-colreorder/**',
		'node_modules/datatables.net-colreorder-bs5/**',
		'node_modules/datatables.net-fixedcolumns/**',
		'node_modules/datatables.net-fixedcolumns-bs5/**',
		'node_modules/datatables.net-fixedheader/**',
		'node_modules/datatables.net-fixedheader-bs5/**',
		'node_modules/datatables.net-keytable/**',
		'node_modules/datatables.net-keytable-bs5/**',
		'node_modules/datatables.net-responsive/**',
		'node_modules/datatables.net-responsive-bs5/**',
		'node_modules/datatables.net-rowreorder/**',
		'node_modules/datatables.net-rowreorder-bs5/**',
		'node_modules/datatables.net-scroller/**',
		'node_modules/datatables.net-scroller-bs5/**',
		'node_modules/datatables.net-select/**',
		'node_modules/datatables.net-select-bs5/**',
		'node_modules/datepickk/**',
		'node_modules/dropzone/**',
		'node_modules/flag-icons/**',
		'node_modules/intro.js/**',
		'node_modules/ionicons/**',
		'node_modules/isotope-layout/**',
  	'node_modules/jquery/**',
		'node_modules/jquery-knob/**',
		'node_modules/jquery-migrate/**',
		'node_modules/jquery-mockjax/**',
		'node_modules/jquery-sparkline/**',
  	'node_modules/jquery-ui-dist/**',
		'node_modules/jquery.maskedinput/**',
		'node_modules/jquery-typeahead/**',
  	'node_modules/js-cookie/**',
		'node_modules/jstree/**',
		'node_modules/jszip/**',
		'node_modules/jvectormap-content/**',
		'node_modules/jvectormap-next/**',
		'node_modules/kbw-countdown/**',
		'node_modules/lightbox2/**',
		'node_modules/lity/**',
		'node_modules/masonry-layout/**',
		'node_modules/moment/**',
		'node_modules/oclazyload/**',
  	'node_modules/pace-js/**',
		'node_modules/parsleyjs/**',
		'node_modules/pdfmake/**',
  	'node_modules/perfect-scrollbar/**',
  	'node_modules/photoswipe/**',
  	'node_modules/quill/**',
		'node_modules/raphael/**',
		'node_modules/select-picker/**',
		'node_modules/select2/**',
		'node_modules/simple-line-icons/**',
		'node_modules/spectrum-colorpicker2/**',
		'node_modules/summernote/**',
		'node_modules/sweetalert/**',
		'node_modules/swiper/**',
		'node_modules/switchery/**',
		'node_modules/tag-it/**',
		'node_modules/x-editable-bs4/**'
	], { base: './node_modules/' }).pipe(copy(distPath + '/assets/plugins/'+ theme +'/', { prefix: 1 }));
};

export function cssVendor() {
  return gulp.src([
		'node_modules/animate.css/animate.min.css',
		'node_modules/@fortawesome/fontawesome-free/css/all.min.css',
		'node_modules/jquery-ui-dist/jquery-ui.min.css',
		'node_modules/pace-js/themes/black/pace-theme-flash.css',
		'node_modules/perfect-scrollbar/css/perfect-scrollbar.css'
	])
	.pipe(concat('vendor.min.css'))
	.pipe(minifyCSS())
	.pipe(gulp.dest(distPath + '/assets/css/'+ theme +'/'))
	.pipe(livereload());
};

export function cssImg() {
	return gulp.src([ srcPath + '/scss/images/**' ])
		.pipe(copy(distPath + '/assets/css/'+ theme +'/images', { prefix: 4 }));
};

export function cssApp() {
	return gulp.src([
		srcPath + '/scss/styles.scss'
	])
	.pipe(sourcemaps.init())
	.pipe(sass({ includePaths: ['node_modules'] }).on('error', sass.logError))
	.pipe(concat('app.min.css'))
	.pipe(autoprefixer())
	.pipe(minifyCSS())
	.pipe(sourcemaps.write('.'))
	.pipe(gulp.dest(distPath + '/assets/css/'+ theme +'/'))
	.pipe(livereload());
};

export function watch() {
	livereload.listen();
	gulp.watch(srcPath + '/scss/**/*.scss', gulp.series(cssApp));
	gulp.watch(srcPath + '/js/**/*.js', gulp.series(jsApp, jsDemo));
};

export default gulp.series(
	cssVendor,
	cssApp,
	cssImg,
	fonts,
	plugins,
	jsVendor,
	jsApp,
	jsDemo,
);
