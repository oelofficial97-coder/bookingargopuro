document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.table').forEach((table) => {
        const labels = [...table.querySelectorAll('thead th')].map((header) => header.textContent.trim());
        table.querySelectorAll('tbody tr').forEach((row) => {
            const cells = [...row.querySelectorAll('td')];
            if (cells.length !== labels.length) return;
            cells.forEach((cell, index) => cell.dataset.label = labels[index]);
        });
    });

    if (!window.jQuery || !window.jQuery.fn.DataTable || window.innerWidth < 768) return;
    window.jQuery('.table').each(function () {
        if (window.jQuery.fn.dataTable.isDataTable(this)) return;
        window.jQuery(this).DataTable({paging:false,searching:false,info:false,responsive:true,language:{emptyTable:'Data belum tersedia'}});
    });
});
