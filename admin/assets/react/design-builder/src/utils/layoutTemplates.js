/**
 * Layout Templates for Preview
 *
 * @package APVM
 * @subpackage Design_Builder
 * @since 0.6.0
 */

/**
 * Generate Grid Layout HTML
 *
 * @param {Array} posts Array of mock post objects
 * @return {string} HTML string
 */
export const generateGridHTML = (posts) => {
    return posts.map(post => `
        <article class="apvm-grid-item">
            <div class="apvm-grid-item-thumbnail">
                <a href="#">
                    <img src="${post.image}" alt="${post.title}" class="apvm-thumbnail-img" />
                </a>
            </div>
            <div class="apvm-grid-item-content">
                <h3 class="apvm-grid-item-title">
                    <a href="#">${post.title}</a>
                </h3>
                <div class="apvm-grid-item-meta">
                    <span class="apvm-meta-date">${post.date}</span>
                    <span class="apvm-meta-author">by ${post.author}</span>
                </div>
                <div class="apvm-grid-item-excerpt">
                    ${post.excerpt}
                </div>
                <a href="#" class="apvm-grid-item-link">Read More</a>
            </div>
        </article>
    `).join('');
};

/**
 * Generate List Layout HTML
 *
 * @param {Array} posts Array of mock post objects
 * @return {string} HTML string
 */
export const generateListHTML = (posts) => {
    return posts.map(post => `
        <article class="apvm-list-item">
            <div class="apvm-list-item-thumbnail">
                <a href="#">
                    <img src="${post.image}" alt="${post.title}" class="apvm-thumbnail-img" />
                </a>
            </div>
            <div class="apvm-list-item-content">
                <h3 class="apvm-list-item-title">
                    <a href="#">${post.title}</a>
                </h3>
                <div class="apvm-list-item-meta">
                    <span class="apvm-meta-date">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M11 1a1 1 0 0 1 1 1v1h1a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h1V2a1 1 0 1 1 2 0v1h4V2a1 1 0 0 1 1-1zM3 5a1 1 0 0 0-1 1v1h12V6a1 1 0 0 0-1-1H3zm-1 4v5a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V9H2z"/>
                        </svg>
                        ${post.date}
                    </span>
                    <span class="apvm-meta-author">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM2 14s-1 0-1-1 1-4 7-4 7 3 7 4-1 1-1 1H2z"/>
                        </svg>
                        ${post.author}
                    </span>
                    <span class="apvm-meta-category">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                        </svg>
                        ${post.category}
                    </span>
                </div>
                <div class="apvm-list-item-excerpt">
                    ${post.excerpt}
                </div>
                <a href="#" class="apvm-list-item-link">
                    Read More
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                        <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                    </svg>
                </a>
            </div>
        </article>
    `).join('');
};

/**
 * Generate Table Layout HTML
 *
 * @param {Array} posts Array of mock post objects
 * @return {string} HTML string
 */
export const generateTableHTML = (posts) => {
    const rows = posts.map(post => `
        <tr class="apvm-table-row">
            <td class="apvm-table-col-thumbnail">
                <a href="#">
                    <img src="${post.image}" alt="${post.title}" width="60" height="60" class="apvm-table-thumbnail" />
                </a>
            </td>
            <td class="apvm-table-col-title">
                <a href="#" class="apvm-table-title-link">${post.title}</a>
            </td>
            <td class="apvm-table-col-author">
                ${post.author}
            </td>
            <td class="apvm-table-col-date">
                ${post.date}
            </td>
            <td class="apvm-table-col-category">
                ${post.category}
            </td>
        </tr>
    `).join('');

    return `
        <table class="apvm-table">
            <thead>
                <tr>
                    <th class="apvm-table-col-thumbnail">Image</th>
                    <th class="apvm-table-col-title">Title</th>
                    <th class="apvm-table-col-author">Author</th>
                    <th class="apvm-table-col-date">Date</th>
                    <th class="apvm-table-col-category">Category</th>
                </tr>
            </thead>
            <tbody>
                ${rows}
            </tbody>
        </table>
    `;
};

/**
 * Generate Pagination HTML
 *
 * @param {string} type Pagination type: 'numbered', 'load_more', or 'infinite'
 * @return {string} HTML string
 */
export const generatePaginationHTML = (type = 'numbered') => {
    if (type === 'load_more' || type === 'infinite') {
        return `
            <div class="apvm-load-more-wrapper">
                <button class="apvm-load-more-btn">
                    <span class="apvm-load-more-text">Load More</span>
                </button>
                <p class="apvm-load-more-counter">Showing 12 of 48 posts</p>
            </div>
        `;
    }

    // Numbered pagination (default)
    return `
        <nav class="apvm-pagination">
            <button class="apvm-pagination-btn apvm-pagination-prev" disabled>
                <span aria-hidden="true">«</span>
            </button>
            <button class="apvm-pagination-btn apvm-pagination-number">1</button>
            <button class="apvm-pagination-btn apvm-pagination-number active" disabled>2</button>
            <button class="apvm-pagination-btn apvm-pagination-number">3</button>
            <span class="apvm-pagination-ellipsis">…</span>
            <button class="apvm-pagination-btn apvm-pagination-number">10</button>
            <button class="apvm-pagination-btn apvm-pagination-next">
                <span aria-hidden="true">»</span>
            </button>
        </nav>
    `;
};
