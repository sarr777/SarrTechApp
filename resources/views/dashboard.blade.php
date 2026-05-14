
<!-- Section Head -->
@include("sections.admin.head")

<body>
	<!-- Section Loader -->
	<div id="page-loader" class="fade show">
		<span class="spinner"></span>
	</div>

	<!-- Container -->
	<div id="page-container" class="fade page-sidebar-fixed page-header-fixed">

		<!-- Section Menu haut -->
		@include("sections.admin.menuHaut")

		<!-- Section Menu Gauche -->
		@include("sections.admin.menuGauche")

		<!-- Section Base Content -->
		@include("sections.admin.baseContent")

		<!-- Section Config -->
		@include("sections.admin.config")

		<!-- Section scroll to top -->
		<a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
	</div>

    <!-- Section Script -->
	@include("sections.admin.script")
</body>
</html>
