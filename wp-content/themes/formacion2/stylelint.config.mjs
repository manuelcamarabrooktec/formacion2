/** @type {import("stylelint").Config} */
export default {
  "extends": ["stylelint-config-recommended-scss"],
  "plugins": [
    "stylelint-scss",
    "stylelint-order",
  ],
  "overrides": [
    {
      "files": [
                '!node_modules/**',
                "**/*.scss"
            ],
      "customSyntax": "postcss-scss"
    },
    {
      "files": [
                '!node_modules/**',
                "**/*.scss"
            ],
      "rules": {
        "order/properties-alphabetical-order": true,
        "no-empty-source": null,
        "no-descending-specificity": null,
        "scss/load-partial-extension": null,
        "scss/at-import-no-partial-leading-underscore": null,
      }
    }
  ]
};
