<h1>Le bon talent, en un swipe.</h1>

<?php if (student_id()): ?>
    <p>Connecté (étudiant n°<?= student_id() ?>)</p>
<?php else: ?>
    <p>Non connecté.</p>
<?php endif; ?>