@extends('layouts.master')

@section('css')
	<!-- dhtmlxGantt CSS -->
	<link href="https://cdn.dhtmlx.com/gantt/edge/dhtmlxgantt.css" rel="stylesheet">

		<style>
			/* Force first column (task name) to be wide */
			.gantt_grid_scale .gantt_grid_head_cell,
			.gantt_grid_data .gantt_cell {
			width: 180px !important;
			max-width: 180px !important;
				min-width: 120px !important;
				overflow: visible !important;
			}
		
		/* Ensure text is visible in date cells */
		.gantt_grid_data .gantt_cell[data-column-name="start_date"],
		.gantt_grid_data .gantt_cell[data-column-name="end_date"] {
			white-space: normal;
			overflow: visible;
			text-overflow: initial;
			padding: 5px 12px 5px 15px;
			text-align: left !important;
		}
		
		/* Fix header cells width */
		.gantt_grid_scale .gantt_grid_head_cell[data-column-name="start_date"],
		.gantt_grid_scale .gantt_grid_head_cell[data-column-name="end_date"] {
			width: 130px !important;
			text-align: left !important;
		}
		
		/* Text column larger width */
		.gantt_grid_scale .gantt_grid_head_cell[data-column-name="text"],
		.gantt_grid_data .gantt_cell[data-column-name="text"] {
			width: 200px !important;
		}
		
		/* Client column width */
		.gantt_grid_scale .gantt_grid_head_cell[data-column-name="client_name"],
		.gantt_grid_data .gantt_cell[data-column-name="client_name"] {
			width: 170px !important;
		}
		
		/* Status styling with improved contrast and width */
			.status-realise .gantt_task_content {
				background-color: #28a745 !important; /* Green */
			border: 1px solid #1e7e34;
			}

			.status-encours .gantt_task_content {
				background-color: #ffc107 !important; /* Yellow */
				color: #000 !important;
			border: 1px solid #d39e00;
			}

			.status-planifie .gantt_task_content {
				background-color: #007bff !important; /* Blue */
			border: 1px solid #0062cc;
			}
		
			.status-suspendu .gantt_task_content {
			background-color: #dc3545 !important; /* Red */
			border: 1px solid #bd2130;
		}
		
		/* Make project bars distinct */
		.gantt_task_project {
			background-color: #5369a3;
			border: 1px solid #3f4c7a;
		}

		/* Enhanced tooltips */
		.gantt_tooltip {
			padding: 10px;
			position: absolute;
			z-index: 31;
			background-color: #fff;
			border: 1px solid #dee2e6;
			border-radius: 6px;
			box-shadow: 0 6px 12px rgba(0,0,0,0.15);
			max-width: 300px;
			line-height: 1.5;
			font-size: 13px;
			color: #333; /* Ensure text is dark */
		}
		
		.gantt_tooltip b {
			font-weight: 600;
			color: #1a1a1a;
		}

		.gantt_tooltip .quantity-text {
			color: #007bff;
			font-weight: 600;
		}
		
		/* Force tooltip text to be visible */
		.gantt_tooltip_title, .gantt_tooltip_line {
			color: #333 !important;
		}

		/* Fix any tooltip child elements to ensure visibility */
		.gantt_tooltip * {
			color: inherit;
		}
		
		/* Better scale appearance */
		.gantt_scale_cell {
			font-weight: 600;
		}
		
		/* Add hover effect to tasks */
		.gantt_task_line:hover {
			box-shadow: 0 2px 8px rgba(0,0,0,0.2);
			}

		/* Progress styling */
		.gantt_task_progress {
			background-color: rgba(0,0,0,0.2);
		}
		
		/* Filter panel styling */
		#gantt_filters {
			background-color: #f8f9fa;
			padding: 15px;
			border-radius: 4px;
			margin-bottom: 15px;
			border: 1px solid #dee2e6;
		}

		/* Grid scrolling enhancements */
			.gantt_grid {
			border-right: 1px solid #cecece;
			overflow-x: auto !important;
		}
		
		.gantt_grid_scale {
			background-color: #f7f7f7;
			font-weight: bold;
			border-bottom: 1px solid #cecece;
		}
		
		/* Header sticky positioning */
		.gantt_grid_scale, .gantt_task_scale {
			position: sticky;
			top: 0;
			z-index: 10;
			background-color: #f7f7f7;
		}
		
		/* Grid column style improvements */
		.gantt_grid_head_cell {
			padding: 8px;
			border-right: 1px solid #cecece;
			text-align: center;
			font-size: 13px;
		}
		
		/* Add some shadow when scrolling */
		.gantt_data_area {
			box-shadow: inset 0 5px 5px -5px rgba(0,0,0,0.1);
		}
		
		/* Custom row styling and hover effects */
		.gantt_task_row, .gantt_grid_data .gantt_row {
			border-bottom: 1px solid #f0f0f0;
		}
		
		.gantt_grid_data .gantt_row.odd:hover,
		.gantt_grid_data .gantt_row:hover {
			background-color: #f0f8ff;
		}
		
		/* Improve project row styling */
		.gantt_row.gantt_project {
			background-color: #f4f6fa;
			font-weight: bold;
		}
		
		/* Fix specific alignment issues for Date fin */
		.gantt_grid_scale .gantt_grid_head_cell[data-column-name="end_date"],
		.gantt_grid_data .gantt_cell[data-column-name="end_date"] {
			text-align: left !important;
			padding-left: 15px !important;
		}
		
		/* Ensure the header text is aligned left */
		.gantt_grid_scale .gantt_grid_head_text {
			text-align: left !important;
		}
		
		/* Custom class for date cells to ensure left alignment */
		.date-cell-left {
			text-align: left !important;
			width: 100%;
			display: block;
		}
		
		/* Force left alignment for column headers */
		.gantt_grid_head_cell {
			text-align: left !important;
		}

		.gantt_grid_head_cell[data-column-name="end_date"] .gantt_grid_head_text {
			text-align: left !important;
			padding-left: 15px !important;
			width: 100% !important;
			display: block !important;
		}

		/* Custom styles for header alignment */
		.grid_header_left {
			text-align: left !important;
		}

		.grid_header_text_left {
			text-align: left !important;
			padding-left: 15px !important;
			width: 100%;
			display: block;
		}

		/* Improve task bar text visibility */
		.gantt_task_content {
			font-weight: 600;
			padding: 0 5px;
			font-size: 12px;
			line-height: 16px;
			overflow: visible; /* Allow text to overflow if needed */
			white-space: nowrap;
			text-overflow: ellipsis;
		}

		/* Make project bars more distinctive */
		.gantt_task_project .gantt_task_content {
			font-weight: bold;
			font-size: 13px;
			line-height: 20px;
			}

		/* Enhanced scrolling */
		#gantt_here {
			height: 600px;
			overflow: hidden;
			position: relative;
		}

		.gantt_container {
			position: relative;
			overflow: hidden;
			height: 100%;
		}

		.gantt_layout_cell {
			overflow: auto;
		}

		/* Provide better scrollbar styling */
		::-webkit-scrollbar {
			width: 8px;
			height: 8px;
		}

		::-webkit-scrollbar-track {
			background: #f1f1f1;
			border-radius: 4px;
		}

		::-webkit-scrollbar-thumb {
			background: #888;
			border-radius: 4px;
		}

		::-webkit-scrollbar-thumb:hover {
			background: #555;
		}

		/* Styling for tasks without dates */
		.task-no-dates.gantt_task_line {
			width: 150px !important;
			min-width: 150px !important;
			padding-left: 10px;
			padding-right: 10px;
			border-radius: 4px 15px 15px 4px; /* Rounded on the right, square on the left */
			height: 22px;
			line-height: 22px;
			box-shadow: 0 1px 5px rgba(0,0,0,0.15);
			border-width: 1px;
			margin-top: 4px;
			border-left-width: 4px; /* Thicker border on the left */
		}

		.task-no-dates .gantt_task_content {
			padding: 0 5px;
			text-align: center;
			width: 100%;
			font-size: 12px;
			overflow: visible;
			white-space: nowrap;
			font-weight: 600;
			letter-spacing: 0.5px;
		}

		/* Status colors for tasks without dates */
		.status-realise.task-no-dates {
			background-color: #28a745 !important;
			border-color: #1e7e34;
		}

		.status-encours.task-no-dates {
			background-color: #ffc107 !important;
			border-color: #d39e00;
			color: #000 !important;
		}

		.status-encours.task-no-dates .gantt_task_content {
			color: #000 !important;
		}

		.status-planifie.task-no-dates {
			background-color: #007bff !important;
			border-color: #0062cc;
		}

		.status-suspendu.task-no-dates {
			background-color: #dc3545 !important;
			border-color: #bd2130;
		}

		/* Hide tooltips */
		.gantt_tooltip {
			display: block !important;
			visibility: visible !important;
			opacity: 1 !important;
			pointer-events: auto !important;
			color: #333 !important;
		}

		::-webkit-scrollbar-thumb:hover {
			background: #555;
		}
		
		/* Status legend styles */
		.status-legend {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			font-size: 12px;
		}
		
		.legend-color {
			display: inline-block;
			width: 15px;
			height: 15px;
			margin-right: 5px;
			border-radius: 3px;
			vertical-align: middle;
		}
		
		.status-planifie-legend {
			background-color: #007bff;
			border: 1px solid #0062cc;
		}
		
		.status-encours-legend {
			background-color: #ffc107;
			border: 1px solid #d39e00;
		}
		
		.status-realise-legend {
			background-color: #28a745;
			border: 1px solid #1e7e34;
		}
		
		.status-suspendu-legend {
			background-color: #dc3545;
			border: 1px solid #bd2130;
			}
		</style>
@endsection

@section('page-header')
	<!-- breadcrumb -->
	<div class="breadcrumb-header justify-content-between">
		<div class="my-auto">
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto">Planning - Gantt Chart</h4>
			</div>
		</div>
		<div class="d-flex my-xl-auto right-content">
			<div class="mb-3 mb-xl-0">
				<a href="{{ route('planning.index') }}" class="btn btn-primary">
					<i class="fas fa-list"></i> Liste des plannings
				</a>
				<a href="{{ route('planning.addplanning') }}" class="btn btn-success">
					<i class="fas fa-plus"></i> Nouveau planning
				</a>
			</div>
		</div>
	</div>
	<!-- breadcrumb -->
@endsection

@section('content')
	<div class="row">
		<div class="col-md-12">
			<!-- Filters -->
			<div id="gantt_filters" class="mb-3">
				<div class="row align-items-end">
					<div class="col-md-3">
						<div class="form-group mb-0">
							<label for="status_filter" id="status_filter_label">Statut</label>
							<select id="status_filter" class="form-control">
								<option value="all" selected>Tous</option>
								<option value="Planifié">Planifié</option>
								<option value="En cours">En cours</option>
								<option value="Réalisé">Réalisé</option>
								<option value="Suspendu">Suspendu</option>
							</select>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group mb-0">
							<label for="date_filter">Période</label>
							<select id="date_filter" class="form-control">
								<option value="all" selected>Toutes</option>
								<option value="week">Cette semaine</option>
								<option value="month">Ce mois</option>
								<option value="quarter">Ce trimestre</option>
							</select>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group mb-0">
							<label for="scale_filter">Échelle</label>
							<select id="scale_filter" class="form-control">
								<option value="day" selected>Jour</option>
								<option value="week">Semaine</option>
								<option value="month">Mois</option>
							</select>
						</div>
					</div>
					<div class="col-md-2">
						<div class="d-flex flex-column">
							<button id="expand_all" class="btn btn-outline-primary w-100 mb-1">
								<i class="fas fa-expand-arrows-alt"></i> Tout déplier
							</button>
							<button id="collapse_all" class="btn btn-outline-secondary w-100">
								<i class="fas fa-compress-arrows-alt"></i> Tout replier
							</button>
						</div>
					</div>
					<div class="col-md-3">
						<div class="d-flex flex-column">
							<button id="export_pdf" class="btn btn-info w-100 mb-1">
								<i class="fas fa-file-pdf"></i> Exporter en PDF
							</button>
							<button id="clear_filters" class="btn btn-outline-danger w-100">
								<i class="fas fa-filter"></i> Effacer filtres
							</button>
						</div>
					</div>
				</div>
				<div id="active_filters" class="mt-2" style="display:none;">
					<span class="badge badge-pill badge-primary mr-2">Filtres actifs:</span>
					<span id="active_status_filter" class="badge badge-pill badge-info mr-2" style="display:none;"></span>
					<span id="active_date_filter" class="badge badge-pill badge-info mr-2" style="display:none;"></span>
				</div>
				
				<!-- Status Legend -->
				<div class="mt-2 status-legend">
					<span class="mr-3"><span class="legend-color status-planifie-legend"></span> Planifié</span>
					<span class="mr-3"><span class="legend-color status-encours-legend"></span> En cours</span>
					<span class="mr-3"><span class="legend-color status-realise-legend"></span> Réalisé</span>
					<span class="mr-3"><span class="legend-color status-suspendu-legend"></span> Suspendu</span>
				</div>
			</div>
			
			<!-- Gantt Chart Container -->
			<div class="card">
				<div class="card-body p-0">
					<div id="gantt_here" style="width: 100%; height: 75vh; min-height: 600px;"></div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('js')
	<!-- dhtmlxGantt JS -->
	<script src="https://cdn.dhtmlx.com/gantt/edge/dhtmlxgantt.js"></script>
	<script src="https://cdn.dhtmlx.com/gantt/edge/locale/locale_fr.js"></script>
	<script src="https://cdn.dhtmlx.com/gantt/edge/ext/dhtmlxgantt_marker.js"></script>
	<script src="https://cdn.dhtmlx.com/gantt/edge/ext/dhtmlxgantt_tooltip.js"></script>
	<script src="https://cdn.dhtmlx.com/gantt/edge/ext/dhtmlxgantt_critical_path.js"></script>
	<script src="https://cdn.dhtmlx.com/gantt/edge/ext/dhtmlxgantt_auto_scheduling.js"></script>
	<script src="https://cdn.dhtmlx.com/gantt/edge/ext/dhtmlxgantt_undo.js"></script>
	<script src="https://cdn.dhtmlx.com/gantt/edge/ext/dhtmlxgantt_smart_rendering.js"></script>

	<script>
		// Set French locale
		gantt.i18n.setLocale("fr");
		
		// Gantt base config
		gantt.config.xml_date = "%Y-%m-%d";
		gantt.config.readonly = true; // Set to true if you don't want editing
		gantt.config.show_task_cells = false; // Optional: cleaner look when no dates
		gantt.config.grid_width = 630; // Adjusted for 4 columns without Statut
		gantt.config.fit_tasks = true;
		gantt.config.show_grid = true;
		gantt.config.show_chart = true;
		gantt.config.date_grid = "%d %M %Y";
		gantt.config.scale_height = 36;
		
		// Add this to collapse all projects by default
		gantt.config.open_tree_initially = false;
		
		// Make grid section scrollable
		gantt.config.layout = {
			css: "gantt_container",
			rows: [
				{
					cols: [
						{
							view: "grid",
							width: 630, // Match the grid_width setting
							scrollX: "gridScroll",
							scrollY: "scrollVer"
						},
						{ resizer: true, width: 1 },
						{
							view: "timeline",
							scrollX: "scrollHor",
							scrollY: "scrollVer"
						},
						{ view: "scrollbar", id: "scrollVer", group: "vertical" }
					]
				},
				{ view: "scrollbar", id: "scrollHor", group: "horizontal" },
				{ view: "scrollbar", id: "gridScroll", group: "horizontal" }
			]
		};
		
		// Add auto scroll for the calendar view
		gantt.config.autoscroll = true;
		gantt.config.autoscroll_speed = 30;
		
		// Add this to ensure dates are treated as full days without time
		gantt.config.duration_unit = "day";
		gantt.config.duration_step = 1;
		gantt.config.work_time = false; // Ignore working hours, use calendar days
		
		// Add custom column for client name
		gantt.config.columns = [
			{name: "text", label: "N° / OF", tree: true, width: 200, resize: true},
			{name: "client_name", label: "Client", align: "left", width: 170, resize: true},
			{name: "start_date", label: "Date début", align: "left", width: 130, resize: true, template: function(task) {
				return "<div class='date-cell-left'>" + gantt.templates.grid_date_format(task.start_date) + "</div>";
			}},
			{name: "end_date", label: "Date fin", align: "left", width: 130, resize: true, template: function(task) {
				return "<div class='date-cell-left'>" + gantt.templates.grid_date_format(task.end_date) + "</div>";
			}}
		];
		
		// Date formatting templates
		gantt.templates.grid_date_format = function(date) {
			if (!date) return "";
			return gantt.date.date_to_str("%d %M %Y")(date);
		};

		// Date column formatters
		gantt.templates.start_date_grid = function(date) {
			return gantt.templates.grid_date_format(date);
		};

		gantt.templates.end_date_grid = function(date) {
			return gantt.templates.grid_date_format(date);
		};
		
		// Set up day scale by default
		function setDayScale() {
			gantt.config.scale_unit = "day";
			gantt.config.step = 1;
			gantt.config.date_scale = "%d %M";
			gantt.config.subscales = [];
			gantt.config.min_column_width = 50;
		}
		setDayScale();
		
		// Custom header template to force left alignment
		gantt.templates.grid_header_class = function(columnName, column) {
			return "grid_header_left";
		};

		// Custom cell for header to ensure alignment
		gantt.templates.grid_header_content = function(columnName, column) {
			return "<div class='grid_header_text_left'>" + column.label + "</div>";
		};
		
		// Configure week scale
		function setWeekScale() {
			gantt.config.scale_unit = "week";
			gantt.config.step = 1;
			gantt.config.date_scale = "Semaine %W";
			gantt.config.subscales = [
				{unit: "day", step: 1, date: "%d %M"}
			];
			gantt.config.min_column_width = 80;
		}
		
		// Configure month scale
		function setMonthScale() {
			gantt.config.scale_unit = "month";
			gantt.config.step = 1;
			gantt.config.date_scale = "%F";
			gantt.config.subscales = [
				{unit: "week", step: 1, date: "Sem. %W"}
			];
			gantt.config.min_column_width = 120;
		}
		
		// Set today marker
		gantt.plugins({
			marker: true,
			tooltip: true, // Re-enable tooltips
			critical_path: true,
			auto_scheduling: true,
			undo: true,
			smart_rendering: true
		});
		
		// Enable tooltips for specific information display
		gantt.config.show_task_cells = false;
		gantt.config.show_tooltips = true;
		
		// Enable smart rendering and touch support
		gantt.config.smart_rendering = true;
		gantt.config.touch = true;
		gantt.config.touch_drag = 100;
		gantt.config.touch_feedback = true;
		
		var todayMarker = gantt.addMarker({
			start_date: new Date(),
			css: "today",
			text: "Aujourd'hui",
			title: "Aujourd'hui: " + gantt.date.date_to_str("%d %M %Y")(new Date())
		});
		
		// Update today marker every hour to ensure date changes at midnight
		setInterval(function() {
			var today = new Date();
			// Set time to beginning of day to ensure consistency
			today.setHours(0, 0, 0, 0);
			gantt.getMarker(todayMarker).start_date = today;
			gantt.getMarker(todayMarker).title = "Aujourd'hui: " + gantt.date.date_to_str("%d %M %Y")(today);
			gantt.updateMarker(todayMarker);
		}, 1000*60*60); // Check every hour
		
		// Configure tooltips with quantity information
		gantt.templates.tooltip_text = function(start, end, task) {
			var html = "<div class='gantt-tooltip-content' style='color:#333;'>";
			var progress = Math.round(task.progress * 100);
			
			if (task.type === "project") {
				// Project level tooltip (Commande)
				html += "<b>Commande:</b> " + task.text + "<br/>";
				html += "<b>Client:</b> " + task.client_name + "<br/>";
				html += "<b>Taux de Réalisation:</b> " + progress + "%<br/>";
				
				if (task.instruction) {
					html += "<b>Instructions:</b> " + task.instruction + "<br/>";
				}
			} else {
				// Task level tooltip (OF) with quantity details
				html += "<b>OF:</b> " + task.text + "<br/>";
				html += "<b>Client:</b> " + task.client_name + "<br/>";
				html += "<b>Statut:</b> " + task.status + "<br/>";
				html += "<b>Taux de Réalisation:</b> " + progress + "%<br/><br/>";
				
				// Show quantity comparisons (declared/planned)
				html += "<div style='padding-left:10px'>";
				
				if (task.pf_qty > 0 || task.fabricated_pf_qty > 0) {
					html += "<b>PF:</b> <span class='quantity-text'>" + (task.fabricated_pf_qty || 0) + "</span> / " + (task.pf_qty || 0) + "<br/>";
				}
				
				if (task.set_qty > 0 || task.fabricated_set_qty > 0) {
					html += "<b>Set:</b> <span class='quantity-text'>" + (task.fabricated_set_qty || 0) + "</span> / " + (task.set_qty || 0) + "<br/>";
				}
				
				if (task.tester_qty > 0 || task.fabricated_tester_qty > 0) {
					html += "<b>Testeur:</b> <span class='quantity-text'>" + (task.fabricated_tester_qty || 0) + "</span> / " + (task.tester_qty || 0) + "<br/>";
				}
				
				html += "</div>";
				
				if (task.chaine) {
					html += "<b>Chaîne:</b> " + task.chaine + "<br/>";
				}
				
				if (task.product_name && task.product_name !== 'Non spécifié') {
					html += "<b>Produit:</b> " + task.product_name + "<br/>";
				}
				
				if (task.instruction) {
					html += "<b>Instructions:</b> " + task.instruction + "<br/>";
				}
			}
			
			if (task.start_date && task.end_date) {
				html += "<br/><b>Date début:</b> " + gantt.date.date_to_str("%d %M %Y")(task.start_date) + "<br/>";
				html += "<b>Date fin:</b> " + gantt.date.date_to_str("%d %M %Y")(task.end_date) + "<br/>";
				
				if (task.start_date.getTime() !== task.end_date.getTime()) {
					html += "<b>Durée:</b> " + Math.round((task.end_date - task.start_date)/(1000*60*60*24)) + " jours<br/>";
				}
			}
			
			html += "</div>";
			return html;
		};
		
		// Task class based on status
		gantt.templates.task_class = function (start, end, task) {
			var classes = [];
			
			if (task.type === "project") {
				classes.push("gantt_project");
			} else {
				// Add status-based class
				if (task.status === "Réalisé") classes.push("status-realise");
				else if (task.status === "En cours") classes.push("status-encours");
				else if (task.status === "Planifié") classes.push("status-planifie");
				else if (task.status === "Suspendu") classes.push("status-suspendu");
				
				// For tasks without proper end dates or explicitly marked as having no dates
				if (task.has_dates === false || task.end_date === null || 
				    (task.start_date && task.end_date && 
					 Math.abs(task.end_date.getTime() - task.start_date.getTime()) <= 24*60*60*1000)) {
					classes.push("task-no-dates");
				}
			}
			
			return classes.join(" ");
		};
		
		// Task content label
		gantt.templates.task_text = function (start, end, task) {
			var progress = Math.round(task.progress * 100);
			
			if (task.type === "project") {
				return task.text + " - " + progress + "% Réal."; // Show commande number with completion %
			}
			
			// Check if this is a task without dates (using the custom flag or by checking dates)
			var hasNoDates = task.has_dates === false || 
				!task.start_date || !task.end_date || 
				(task.start_date && task.end_date && task.start_date.getTime() === task.end_date.getTime());
			
			if (hasNoDates) {
				// More compact display for tasks without dates, with better spacing
				return task.text + "  |  " + progress + "% Réal.";
			}
			
			// Regular display for tasks with dates
			return task.text + " - " + progress + "% Réal.";
		};
		
		// Status filter
		var statusFilter = null;
		$("#status_filter").on("change", function() {
			statusFilter = $(this).val();
			if (statusFilter === "all") {
				statusFilter = null;
				console.log("Status filter cleared");
				$("#active_status_filter").hide();
			} else {
				console.log("Status filter set to: " + statusFilter);
				$("#active_status_filter").text("Statut: " + statusFilter).show();
			}
			
			// Update UI to show active filter
			if (statusFilter) {
				$("#status_filter").addClass("border-primary");
				$("#status_filter_label").html("Statut: <strong>" + statusFilter + "</strong>");
			} else {
				$("#status_filter").removeClass("border-primary");
				$("#status_filter_label").text("Statut");
			}
			
			updateActiveFiltersDisplay();
			
			// Force refresh of data with new filter
			gantt.refreshData();
		});

		// Date filter
		var dateFilter = null;
		$("#date_filter").on("change", function() {
			dateFilter = $(this).val();
			var today = new Date();
			
			if (dateFilter === "week") {
				var startOfWeek = new Date(today);
				startOfWeek.setDate(today.getDate() - today.getDay());
				var endOfWeek = new Date(startOfWeek);
				endOfWeek.setDate(startOfWeek.getDate() + 6);
				
				gantt.config.start_date = startOfWeek;
				gantt.config.end_date = endOfWeek;
				
				$("#active_date_filter").text("Période: Cette semaine").show();
			} else if (dateFilter === "month") {
				var startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
				var endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
				
				gantt.config.start_date = startOfMonth;
				gantt.config.end_date = endOfMonth;
				
				$("#active_date_filter").text("Période: Ce mois").show();
			} else if (dateFilter === "quarter") {
				var quarterMonth = Math.floor(today.getMonth() / 3) * 3;
				var startOfQuarter = new Date(today.getFullYear(), quarterMonth, 1);
				var endOfQuarter = new Date(today.getFullYear(), quarterMonth + 3, 0);
				
				gantt.config.start_date = startOfQuarter;
				gantt.config.end_date = endOfQuarter;
				
				$("#active_date_filter").text("Période: Ce trimestre").show();
			} else {
				gantt.config.start_date = null;
				gantt.config.end_date = null;
				$("#active_date_filter").hide();
			}
			
			updateActiveFiltersDisplay();
			gantt.render();
		});
		
		// Clear filters button
		$("#clear_filters").on("click", function() {
			// Reset status filter
			statusFilter = null;
			$("#status_filter").val("all").removeClass("border-primary");
			$("#status_filter_label").text("Statut");
			$("#active_status_filter").hide();
			
			// Reset date filter
			dateFilter = null;
			$("#date_filter").val("all");
			$("#active_date_filter").hide();
			gantt.config.start_date = null;
			gantt.config.end_date = null;
			
			// Hide active filters display
			updateActiveFiltersDisplay();
			
			// Refresh the chart
			gantt.refreshData();
			gantt.render();
		});
		
		// Function to update active filters display
		function updateActiveFiltersDisplay() {
			if (statusFilter || dateFilter !== null && dateFilter !== "all") {
				$("#active_filters").show();
			} else {
				$("#active_filters").hide();
			}
		}

		// Scale filter
		$("#scale_filter").on("change", function() {
			var value = $(this).val();
			if (value === "day") {
				setDayScale();
			} else if (value === "week") {
				setWeekScale();
			} else if (value === "month") {
				setMonthScale();
			}
			gantt.render();
		});
		
		// PDF Export
		$("#export_pdf").on("click", function() {
			gantt.exportToPDF({
				name: "planning_gantt.pdf",
				header: "<h1>Planning de production</h1>",
				footer: "Page {#pageNum} sur {#totalPages}",
				locale: "fr",
				raw: true
			});
		});
		
		// Expand/Collapse buttons
		$("#expand_all").on("click", function() {
			expandAll();
		});

		$("#collapse_all").on("click", function() {
			collapseAll();
		});

		// Filter tasks based on selected filters
		gantt.attachEvent("onBeforeTaskDisplay", function(id, task) {
			// Status filter logic
			if (statusFilter && task.status !== statusFilter) {
				// If it's not a project and status doesn't match, don't show
				if (task.type !== "project") {
					return false;
				}
				
				// For projects, check if any child has matching status
				var children = gantt.getChildren(id);
				if (children.length) {
					var validChild = false;
					for (var i = 0; i < children.length; i++) {
						var child = gantt.getTask(children[i]);
						if (child.status === statusFilter) {
							validChild = true;
							break;
						}
					}
					
					if (!validChild) {
						console.log("Project " + task.text + " hidden - no children with status: " + statusFilter);
					}
					
					return validChild;
				}
				
				console.log("Project " + task.text + " hidden - no children");
				return false;
			}
			return true;
		});

		// Initialize Gantt
		gantt.init("gantt_here");

		// Handler for tasks without dates - ensure they match parent start date
		gantt.attachEvent("onTaskLoading", function(task) {
			// If this is not a project
			if (task.type !== "project") {
				// Find parent task
				var parent = task.parent ? gantt.getTask(task.parent) : null;
				
				// If we have a parent with a start date
				if (parent && parent.start_date) {
					// Force task to start at parent start date
					task.start_date = new Date(parent.start_date);
					
					// If task doesn't have an end date
					if (!task.end_date) {
						// Create end date 1 day after start date
						var endDate = new Date(task.start_date);
						endDate.setDate(endDate.getDate() + 1);
						task.end_date = endDate;
						task.duration = 1; // One day duration
						task.has_dates = false;
					}
				} else if (!task.start_date || !task.end_date) {
					// Default to today if no parent dates
					var today = new Date();
					task.start_date = today;
					task.end_date = new Date(today.getTime() + 24*60*60*1000); // Add one day
					task.duration = 1;
					task.has_dates = false;
				}
			}
			
			return true;
		});

		// Additional handler to force alignment after data parsing
		gantt.attachEvent("onParse", function() {
			console.log("Data parsed - aligning task dates with parents");
			
			// Delay to ensure all tasks are loaded
			setTimeout(function() {
				gantt.eachTask(function(task) {
					if (task.type !== "project") {
						// Get parent
						var parentId = task.parent;
						if (parentId) {
							var parent = gantt.getTask(parentId);
							if (parent && parent.start_date) {
								// Set task start date to match parent
								task.start_date = new Date(parent.start_date);
								gantt.updateTask(task.id);
							}
						}
					}
				});
				gantt.render();
			}, 100);
		});

		// Ensure task dates align with parent after data load
		gantt.attachEvent("onGanttDataRender", function() {
			console.log("Data rendered - aligning task dates with parents");
			
			// Process all tasks to ensure alignment with parent
			gantt.eachTask(function(task) {
				// Skip projects
				if (task.type === "project") return;
				
				// Get parent
				var parent = task.parent ? gantt.getTask(task.parent) : null;
				if (!parent || !parent.start_date) return;
				
				// Force task to start at parent start date
				var parentStartDate = new Date(parent.start_date);
				if (task.start_date.getTime() !== parentStartDate.getTime()) {
					task.start_date = parentStartDate;
					
					// If this is a task without real dates, adjust end date too
					if (task.has_dates === false) {
						var endDate = new Date(parentStartDate);
						endDate.setDate(endDate.getDate() + 1);
						task.end_date = endDate;
						task.duration = 1;
					}
					
					// Update the task
					gantt.updateTask(task.id);
				}
			});
		});

		// Expand/collapse all functionality
		function collapseAll() {
			gantt.eachTask(function(task) {
				if (task.type === "project") {
					gantt.close(task.id);
				}
			});
		}

		function expandAll() {
			gantt.eachTask(function(task) {
				if (task.type === "project") {
					gantt.open(task.id);
				}
			});
		}

		// Ensure all projects are initially collapsed
		gantt.attachEvent("onParse", function() {
			collapseAll();
		});

		// Load fab orders grouped by saleOrderId
		gantt.load("{{ route('gantt.fab.orders') }}");
		
		// Scroll today into view
		gantt.attachEvent("onGanttRender", function(){
			setTimeout(function() {
				var today = new Date();
				gantt.showDate(today);
				
				// Ensure grid is scrollable
				document.querySelectorAll('.gantt_grid').forEach(function(el) {
					el.style.overflowX = 'auto';
				});
				
				// No need to reposition tasks without dates since we want them at their parent start date
			}, 500);
		});
	</script>
@endsection
