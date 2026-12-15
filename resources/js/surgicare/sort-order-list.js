export function compareBySortOrder(a, b) {
    return a.sort_order - b.sort_order;
}

export function renumberSortOrders(items) {
    items.forEach((row, i) => {
        row.sort_order = i + 1;
    });
}

export function insertItemAtOrder(items, newItem, targetOrder) {
    const sorted = [...items].sort(compareBySortOrder);
    const index = Math.min(Math.max(targetOrder - 1, 0), sorted.length);
    sorted.splice(index, 0, newItem);
    renumberSortOrders(sorted);

    return sorted;
}

export function moveItemToOrder(items, itemKey, targetOrder, keyProperty) {
    const sorted = [...items].sort(compareBySortOrder);
    const idx = sorted.findIndex((row) => row[keyProperty] === itemKey);
    if (idx === -1) {
        return items;
    }

    const [item] = sorted.splice(idx, 1);
    const insertAt = Math.min(Math.max(targetOrder - 1, 0), sorted.length);
    sorted.splice(insertAt, 0, item);
    renumberSortOrders(sorted);

    return sorted;
}
