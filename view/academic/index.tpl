{% include 'academic/tabs.tpl' with {'active_tab': 'classrooms', 'is_admin': is_admin} %}

<!-- Year selector + Create classroom button -->
<div class="card mb-4">
    <div class="card-body py-2 d-flex justify-content-between align-items-center">
        <form method="get" class="form-inline">
            <label class="mr-2"><strong>{{ 'AcademicYear'|get_plugin_lang('SchoolPlugin') }}:</strong></label>
            <select name="year_id" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                {% for y in years %}
                <option value="{{ y.id }}" {{ year_id == y.id ? 'selected' : '' }}>
                    {{ y.name }} {{ y.active ? '' : '(Inactivo)' }}
                </option>
                {% endfor %}
            </select>
        </form>
        <div class="d-flex align-items-center">
            {% if year_id %}
            <div class="btn-group mr-2">
                <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-download"></i> Exportar enlaces Meet
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="{{ _p.web_plugin }}school/src/academic/export_meet.php?year_id={{ year_id }}&format=xlsx">
                        <i class="fas fa-file-excel text-success mr-1"></i> Excel (.xlsx)
                    </a>
                    <a class="dropdown-item" href="{{ _p.web_plugin }}school/src/academic/export_meet.php?year_id={{ year_id }}&format=pdf">
                        <i class="fas fa-file-pdf text-danger mr-1"></i> PDF
                    </a>
                    <a class="dropdown-item" href="{{ _p.web_plugin }}school/src/academic/export_meet.php?year_id={{ year_id }}&format=docx">
                        <i class="fas fa-file-word text-primary mr-1"></i> Word (.docx)
                    </a>
                </div>
            </div>
            {% endif %}
            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#classroomModal" onclick="resetClassroomForm()">
                <i class="fas fa-plus"></i> {{ 'AddClassroom'|get_plugin_lang('SchoolPlugin') }}
            </button>
        </div>
    </div>
</div>

{% if years|length == 0 %}
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle"></i> {{ 'NoAcademicYears'|get_plugin_lang('SchoolPlugin') }}
    {% if is_admin %}
    <a href="{{ _p.web }}academic/settings" class="btn btn-sm btn-outline-primary ml-2">
        <i class="fas fa-cogs"></i> {{ 'AcademicSettings'|get_plugin_lang('SchoolPlugin') }}
    </a>
    {% endif %}
</div>
{% elseif classrooms_by_level|length == 0 %}
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i> {{ 'NoClassrooms'|get_plugin_lang('SchoolPlugin') }}
</div>
{% else %}
    {% for levelName, classrooms in classrooms_by_level %}
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-layer-group"></i> <strong>{{ levelName }}</strong>
            <span class="badge badge-secondary ml-2">{{ classrooms|length }} {{ 'Classrooms'|get_plugin_lang('SchoolPlugin')|lower }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>{{ 'Grade'|get_plugin_lang('SchoolPlugin') }}</th>
                            <th>{{ 'Section'|get_plugin_lang('SchoolPlugin') }}</th>
                            <th>{{ 'Tutor'|get_plugin_lang('SchoolPlugin') }}</th>
                            <th class="text-center">{{ 'Students'|get_plugin_lang('SchoolPlugin') }}</th>
                            <th class="text-center">{{ 'Capacity'|get_plugin_lang('SchoolPlugin') }}</th>
                            <th class="text-center">{{ 'Actions'|get_plugin_lang('SchoolPlugin') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for c in classrooms %}
                        <tr>
                            <td><strong>{{ c.grade_name }}</strong></td>
                            <td><span class="badge badge-primary">{{ c.section_name }}</span></td>
                            <td>
                                {% if c.tutor_name %}
                                    <i class="fas fa-user-tie text-muted"></i> {{ c.tutor_name }}
                                {% else %}
                                    <span class="text-muted">{{ 'NoTutor'|get_plugin_lang('SchoolPlugin') }}</span>
                                {% endif %}
                            </td>
                            <td class="text-center">
                                <span class="badge {% if c.student_count >= c.capacity %}badge-danger{% elseif c.student_count > 0 %}badge-success{% else %}badge-secondary{% endif %}">
                                    {{ c.student_count }}
                                </span>
                            </td>
                            <td class="text-center">{{ c.capacity }}</td>
                            <td class="text-center">
                                <a href="{{ _p.web }}academic/classroom?id={{ c.id }}" class="btn btn-info btn-sm" title="{{ 'ViewClassroom'|get_plugin_lang('SchoolPlugin') }}">
                                    <i class="fas fa-eye"></i>
                                </a>
                                {% if c.session_id %}
                                <button type="button"
                                        class="btn btn-sm btn-classroom-meet {{ c.meet_url ? 'btn-success' : 'btn-outline-success' }}"
                                        data-session-id="{{ c.session_id }}"
                                        data-classroom-name="{{ (c.grade_name ~ ' ' ~ c.section_name ~ ' — ' ~ levelName)|e('html_attr') }}"
                                        data-meet-url="{{ c.meet_url|e('html_attr') }}"
                                        title="{{ c.meet_url ? 'Google Meet: ' ~ c.meet_url : 'Agregar enlace de Google Meet' }}">
                                    <i class="fas fa-video"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm btn-classroom-board {{ c.board_url ? 'btn-board-on' : 'btn-board-off' }}"
                                        data-session-id="{{ c.session_id }}"
                                        data-classroom-name="{{ (c.grade_name ~ ' ' ~ c.section_name ~ ' — ' ~ levelName)|e('html_attr') }}"
                                        data-board-url="{{ c.board_url|e('html_attr') }}"
                                        title="{{ c.board_url ? 'Pizarra digital: ' ~ c.board_url : 'Agregar enlace de la pizarra digital (tizaia.app)' }}">
                                    <i class="fas fa-chalkboard"></i>
                                </button>
                                {% else %}
                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                        title="Asigne una sesión al aula para poder agregar el enlace de Google Meet">
                                    <i class="fas fa-video-slash"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                        title="Asigne una sesión al aula para poder agregar el enlace de la pizarra digital">
                                    <i class="fas fa-chalkboard"></i>
                                </button>
                                {% endif %}
                                <button class="btn btn-warning btn-sm" onclick="editClassroom({{ c|json_encode|e('html_attr') }})" title="{{ 'Edit'|get_plugin_lang('SchoolPlugin') }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="deleteClassroom({{ c.id }})" title="{{ 'Delete'|get_plugin_lang('SchoolPlugin') }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {% endfor %}
{% endif %}

<!-- Google Meet Modal -->
<div class="modal fade" id="classroomMeetModal" tabindex="-1" role="dialog" aria-labelledby="classroomMeetModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="classroomMeetModalLabel"><i class="fas fa-video mr-1"></i> Enlace de Google Meet</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" id="classroomMeetName" style="font-size:13px;"></p>
                <label for="classroomMeetUrl" class="font-weight-bold" style="font-size:13px;">Enlace de la reunión</label>
                <input type="url" id="classroomMeetUrl" class="form-control" placeholder="https://meet.google.com/abc-defg-hij" autocomplete="off">
                <small class="form-text text-muted">
                    Docentes y alumnos de la sesión de esta aula verán el botón <strong>¡Entrar a clase!</strong>.
                    Deja el campo vacío y guarda para quitar el enlace.
                </small>
                <div id="classroomMeetError" class="alert alert-danger py-2 px-3 mt-2 mb-0 d-none" style="font-size:13px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ 'Close'|get_plugin_lang('SchoolPlugin') }}</button>
                <button type="button" class="btn btn-primary" id="btnSaveClassroomMeet"><i class="fas fa-save mr-1"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Pizarra digital (tizaia.app) Modal -->
<style>
    .btn-board-on  { background:#6d28d9; border-color:#6d28d9; color:#fff; }
    .btn-board-on:hover { background:#5b21b6; border-color:#5b21b6; color:#fff; }
    .btn-board-off { background:transparent; border-color:#6d28d9; color:#6d28d9; }
    .btn-board-off:hover { background:#6d28d9; color:#fff; }
</style>
<div class="modal fade" id="classroomBoardModal" tabindex="-1" role="dialog" aria-labelledby="classroomBoardModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="classroomBoardModalLabel"><i class="fas fa-chalkboard mr-1"></i> Pizarra digital (tizaia.app)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" id="classroomBoardName" style="font-size:13px;"></p>
                <label for="classroomBoardUrl" class="font-weight-bold" style="font-size:13px;">Enlace de la pizarra</label>
                <input type="url" id="classroomBoardUrl" class="form-control" placeholder="https://tizaia.app/..." autocomplete="off">
                <small class="form-text text-muted">
                    Docentes y alumnos de la sesión de esta aula verán el botón <strong>Pizarra</strong>.
                    Deja el campo vacío y guarda para quitar el enlace.
                </small>
                <div id="classroomBoardError" class="alert alert-danger py-2 px-3 mt-2 mb-0 d-none" style="font-size:13px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ 'Close'|get_plugin_lang('SchoolPlugin') }}</button>
                <button type="button" class="btn btn-primary" id="btnSaveClassroomBoard"><i class="fas fa-save mr-1"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Classroom Modal -->
<div class="modal fade" id="classroomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="classroomModalTitle">{{ 'AddClassroom'|get_plugin_lang('SchoolPlugin') }}</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form id="classroomForm">
                    <input type="hidden" name="id" id="classroom_id" value="0">
                    <div class="form-group">
                        <label>{{ 'Grade'|get_plugin_lang('SchoolPlugin') }} *</label>
                        <select class="form-control" id="classroom_grade" required>
                            <option value="">{{ 'SelectOption'|get_plugin_lang('SchoolPlugin') }}</option>
                            {% for g in grades %}
                            <option value="{{ g.id }}" data-level="{{ g.level_name }}">{{ g.level_name }} - {{ g.name }}</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>{{ 'Section'|get_plugin_lang('SchoolPlugin') }} *</label>
                        <select class="form-control" id="classroom_section" required>
                            <option value="">{{ 'SelectOption'|get_plugin_lang('SchoolPlugin') }}</option>
                            {% for s in sections %}
                            <option value="{{ s.id }}">{{ s.name }}</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>{{ 'Tutor'|get_plugin_lang('SchoolPlugin') }}</label>
                        <select id="classroom_tutor" style="width:100%">
                            <option value="">{{ 'NoTutor'|get_plugin_lang('SchoolPlugin') }}</option>
                            {% for t in teachers %}
                            <option value="{{ t.user_id }}">{{ t.lastname }}, {{ t.firstname }}</option>
                            {% endfor %}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>{{ 'Capacity'|get_plugin_lang('SchoolPlugin') }}</label>
                        <input type="number" class="form-control" id="classroom_capacity" value="30" min="1" max="100">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ 'Close'|get_plugin_lang('SchoolPlugin') }}</button>
                <button type="button" class="btn btn-primary" onclick="saveClassroom()">{{ 'SaveChanges'|get_plugin_lang('SchoolPlugin') }}</button>
            </div>
        </div>
    </div>
</div>

<script>
var ajaxUrl = '{{ ajax_url }}';
var yearId = {{ year_id }};

// Inicializa Select2 en el tutor al abrir el modal (solo una vez)
$('#classroomModal').on('shown.bs.modal', function() {
    if (!$('#classroom_tutor').hasClass('select2-hidden-accessible')) {
        $('#classroom_tutor').select2({
            dropdownParent: $('#classroomModal'),
            allowClear: true,
            placeholder: '{{ 'NoTutor'|get_plugin_lang('SchoolPlugin') }}',
            width: '100%'
        });
    }
});

function resetClassroomForm() {
    document.getElementById('classroomModalTitle').textContent = '{{ 'AddClassroom'|get_plugin_lang('SchoolPlugin') }}';
    document.getElementById('classroom_id').value = 0;
    document.getElementById('classroom_grade').value = '';
    document.getElementById('classroom_section').value = '';
    $('#classroom_tutor').val(null).trigger('change');
    document.getElementById('classroom_capacity').value = 30;
}

function editClassroom(c) {
    document.getElementById('classroomModalTitle').textContent = '{{ 'EditClassroom'|get_plugin_lang('SchoolPlugin') }}';
    document.getElementById('classroom_id').value = c.id;
    document.getElementById('classroom_grade').value = c.grade_id;
    document.getElementById('classroom_section').value = c.section_id;
    document.getElementById('classroom_capacity').value = c.capacity;
    // Asigna el valor de tutor después de que Select2 esté inicializado
    $('#classroomModal').one('shown.bs.modal', function() {
        $('#classroom_tutor').val(c.tutor_id || null).trigger('change');
    });
    $('#classroomModal').modal('show');
}

function saveClassroom() {
    var gradeId = document.getElementById('classroom_grade').value;
    var sectionId = document.getElementById('classroom_section').value;
    if (!gradeId || !sectionId) {
        alert('{{ 'SelectGradeAndSection'|get_plugin_lang('SchoolPlugin') }}');
        return;
    }

    var formData = new FormData();
    formData.append('action', 'save_classroom');
    formData.append('id', document.getElementById('classroom_id').value);
    formData.append('academic_year_id', yearId);
    formData.append('grade_id', gradeId);
    formData.append('section_id', sectionId);
    formData.append('tutor_id', document.getElementById('classroom_tutor').value);
    formData.append('capacity', document.getElementById('classroom_capacity').value);

    fetch(ajaxUrl, { method: 'POST', body: formData })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Error');
            }
        });
}

// ── Enlace de Google Meet de la sesión del aula ──
(function () {
    var _meetBtn = null;
    var $input   = document.getElementById('classroomMeetUrl');
    var $error   = document.getElementById('classroomMeetError');
    var $saveBtn = document.getElementById('btnSaveClassroomMeet');

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-classroom-meet');
        if (!btn) { return; }
        _meetBtn = btn;
        document.getElementById('classroomMeetName').textContent = btn.getAttribute('data-classroom-name');
        $input.value = btn.getAttribute('data-meet-url') || '';
        $error.classList.add('d-none');
        $('#classroomMeetModal').modal('show');
    });

    $('#classroomMeetModal').on('shown.bs.modal', function () { $input.focus(); $input.select(); });
    $input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); $saveBtn.click(); } });

    $saveBtn.addEventListener('click', function () {
        if (!_meetBtn) { return; }
        var sessionId = _meetBtn.getAttribute('data-session-id');
        var formData = new FormData();
        formData.append('action', 'save_session_meet');
        formData.append('session_id', sessionId);
        formData.append('meet_url', $input.value.trim());

        $saveBtn.disabled = true;
        $error.classList.add('d-none');
        fetch(ajaxUrl, { method: 'POST', body: formData, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.success) {
                    $error.textContent = data.message || 'No se pudo guardar el enlace.';
                    $error.classList.remove('d-none');
                    return;
                }
                var url = data.meet_url || '';
                // Actualiza todas las aulas que comparten la misma sesión
                document.querySelectorAll('.btn-classroom-meet[data-session-id="' + sessionId + '"]').forEach(function (b) {
                    b.setAttribute('data-meet-url', url);
                    b.setAttribute('title', url ? 'Google Meet: ' + url : 'Agregar enlace de Google Meet');
                    b.classList.toggle('btn-success', url !== '');
                    b.classList.toggle('btn-outline-success', url === '');
                });
                $('#classroomMeetModal').modal('hide');
            })
            .catch(function () {
                $error.textContent = 'Error de conexión. Inténtalo nuevamente.';
                $error.classList.remove('d-none');
            })
            .then(function () { $saveBtn.disabled = false; });
    });
})();

// ── Enlace de la pizarra digital (tizaia.app) de la sesión del aula ──
(function () {
    var _boardBtn = null;
    var $input   = document.getElementById('classroomBoardUrl');
    var $error   = document.getElementById('classroomBoardError');
    var $saveBtn = document.getElementById('btnSaveClassroomBoard');

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-classroom-board');
        if (!btn) { return; }
        _boardBtn = btn;
        document.getElementById('classroomBoardName').textContent = btn.getAttribute('data-classroom-name');
        $input.value = btn.getAttribute('data-board-url') || '';
        $error.classList.add('d-none');
        $('#classroomBoardModal').modal('show');
    });

    $('#classroomBoardModal').on('shown.bs.modal', function () { $input.focus(); $input.select(); });
    $input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); $saveBtn.click(); } });

    $saveBtn.addEventListener('click', function () {
        if (!_boardBtn) { return; }
        var sessionId = _boardBtn.getAttribute('data-session-id');
        var formData = new FormData();
        formData.append('action', 'save_session_board');
        formData.append('session_id', sessionId);
        formData.append('board_url', $input.value.trim());

        $saveBtn.disabled = true;
        $error.classList.add('d-none');
        fetch(ajaxUrl, { method: 'POST', body: formData, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.success) {
                    $error.textContent = data.message || 'No se pudo guardar el enlace.';
                    $error.classList.remove('d-none');
                    return;
                }
                var url = data.board_url || '';
                // Actualiza todas las aulas que comparten la misma sesión
                document.querySelectorAll('.btn-classroom-board[data-session-id="' + sessionId + '"]').forEach(function (b) {
                    b.setAttribute('data-board-url', url);
                    b.setAttribute('title', url ? 'Pizarra digital: ' + url : 'Agregar enlace de la pizarra digital (tizaia.app)');
                    b.classList.toggle('btn-board-on', url !== '');
                    b.classList.toggle('btn-board-off', url === '');
                });
                $('#classroomBoardModal').modal('hide');
            })
            .catch(function () {
                $error.textContent = 'Error de conexión. Inténtalo nuevamente.';
                $error.classList.remove('d-none');
            })
            .then(function () { $saveBtn.disabled = false; });
    });
})();

function deleteClassroom(id) {
    if (!confirm('{{ 'ConfirmDeleteClassroom'|get_plugin_lang('SchoolPlugin') }}')) return;

    var formData = new FormData();
    formData.append('action', 'delete_classroom');
    formData.append('id', id);

    fetch(ajaxUrl, { method: 'POST', body: formData })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                location.reload();
            }
        });
}
</script>
