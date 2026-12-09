import "./bootstrap";

import { createInertiaApp } from "@inertiajs/react";
import { createRoot } from "react-dom/client";

createInertiaApp({
    title: (title) => (title ? `${title} — HIMASTI IT Del` : "Website HIMASTI IT Del"),
    resolve: (name) => {
        const pages = import.meta.glob("./pages/himasti/**/*.jsx");
        const page = pages[`./pages/${name}.jsx`];

        if (!page) {
            throw new Error(`Halaman React Inertia tidak ditemukan: ${name}`);
        }

        return page();
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
    progress: {
        color: "#2F5B96",
        showSpinner: false,
    },
});
