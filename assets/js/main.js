document.addEventListener('DOMContentLoaded', () => {
    const caInput = document.getElementById('ca_score');
    const examInput = document.getElementById('exam_score');
    const previewBox = document.getElementById('grade_preview');

    function calculatePreview() {
        if (!caInput || !examInput || !previewBox) {
            return;
        }

        const ca = parseFloat(caInput.value) || 0;
        const exam = parseFloat(examInput.value) || 0;
        const total = Math.min(ca + exam, 100);

        let grade = 'F';
        let gp = '0.0';
        let badgeClass = 'bg-danger';

        if (total >= 70) {
            grade = 'A';
            gp = '5.0';
            badgeClass = 'bg-success';
        } else if (total >= 60) {
            grade = 'B';
            gp = '4.0';
            badgeClass = 'bg-primary';
        } else if (total >= 50) {
            grade = 'C';
            gp = '3.0';
            badgeClass = 'bg-info';
        } else if (total >= 45) {
            grade = 'D';
            gp = '2.0';
            badgeClass = 'bg-warning text-dark';
        }

        previewBox.innerHTML = `
            <div class="fw-semibold">Automated preview</div>
            <div>Total Score: <strong>${total.toFixed(2)}</strong> / 100</div>
            <div>Projected Grade: <span class="badge ${badgeClass}">${grade}</span></div>
            <div>Grade Point: <strong>${gp}</strong></div>
        `;
    }

    if (caInput && examInput) {
        caInput.addEventListener('input', calculatePreview);
        examInput.addEventListener('input', calculatePreview);
    }
});
