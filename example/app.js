const catalogElement = document.getElementById('catalog');

fetch('../output/products.json')
    .then(response => {

        if (!response.ok) {
            throw new Error('Unable to load catalog.');
        }

        return response.json();

    })
    .then(catalog => {

        catalog.categories.forEach(category => {

            const products = catalog.products.filter(product =>
                product.section_id === category.id
            );

            if (products.length === 0) {
                return;
            }

            const section = document.createElement('section');

            section.innerHTML = `
                <h2>${category.name}</h2>
                <div class="grid"></div>
            `;

            const grid = section.querySelector('.grid');

            products.forEach(product => {

                const article = document.createElement('a');

                article.className = 'card';

                article.href = product.url;

                article.target = '_blank';

                article.rel = 'noopener';

                article.innerHTML = `
                    <img
                        src="${product.image ?? ''}"
                        alt="${product.title}"
                        loading="lazy"
                    >

                    <div class="content">

                        <div class="title">
                            ${product.title}
                        </div>

                        <div class="price">
                            ${product.price} ${product.currency}
                        </div>

                    </div>
                `;

                grid.appendChild(article);

            });

            catalogElement.appendChild(section);

        });

    })
    .catch(error => {

        console.error(error);

        catalogElement.innerHTML = `
            <p>Unable to load catalog.</p>
        `;

    });
