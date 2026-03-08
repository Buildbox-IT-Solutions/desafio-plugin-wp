wp.blocks.registerBlockType('bx/ranking', {

    title: 'Posts Ranking',
    icon: 'star-filled',
    category: 'widgets',

    edit: function () {
        return wp.element.createElement(
            'p',
            {},
            'Posts ranking will appear here.'
        );
    },

    save: function () {
        return null;
    }

});