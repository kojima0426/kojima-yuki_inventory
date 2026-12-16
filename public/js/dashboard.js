const tbody = document.getElementById('stock-alert-body');
const button = document.getElementById('refresh-stock-alerts');
button.addEventListener('click', loadStockAlerts);

async function loadStockAlerts() {
    try {
        const response = await fetch('/api/items?low_stock=1');

        if (!response.ok) {
            throw new Error('Failed to load stock alerts');
        }

        const stockAlertResponse = await response.json();
        tbody.replaceChildren();
        if (stockAlertResponse.data.length === 0) {
            const row = document.createElement('tr');
            const messageCell = document.createElement('td');
            messageCell.colSpan = 6;
            messageCell.textContent = '在庫アラートはありません';
            row.append(messageCell);
            tbody.append(row);
        }

        stockAlertResponse.data.forEach(item => {
            const row = document.createElement('tr');
            const codeCell = document.createElement('td');
            codeCell.textContent = item.item_code;
            row.append(codeCell);

            const nameCell = document.createElement('td');
            const nameLink = document.createElement('a');
            nameLink.className = 'item-name-link';
            nameLink.href = tbody.dataset.itemUrl.replace('__ITEM_ID__', encodeURIComponent(item.id));
            nameLink.textContent = item.name;
            nameCell.append(nameLink);
            row.append(nameCell);

            const categoryCell = document.createElement('td');
            categoryCell.textContent = item.category;
            row.append(categoryCell);

            const stockCell = document.createElement('td');
            stockCell.textContent = item.stock;
            stockCell.classList.add('text-end');
            row.append(stockCell);

            const reorderPointCell = document.createElement('td');
            reorderPointCell.textContent = item.reorder_point;
            reorderPointCell.classList.add('text-end');
            row.append(reorderPointCell);

            const alertCell = document.createElement('td');
            const badge = document.createElement('span');
            badge.classList.add('alert-badge');
            if (item.is_low_stock === true) {
                alertCell.append(badge);
                badge.textContent = '要発注';
            }
            row.append(alertCell);


            tbody.append(row);
        });
    } catch (error) {
        tbody.replaceChildren();
        const messageCell = tbody.insertRow().insertCell();
        messageCell.colSpan = 6;
        messageCell.textContent = '在庫情報の取得に失敗しました';
    }
}

loadStockAlerts();
