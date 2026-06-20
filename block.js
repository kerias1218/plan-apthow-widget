(function (blocks, element, blockEditor, components) {
    const el = element.createElement;
    const InspectorControls = blockEditor.InspectorControls;
    const PanelBody = components.PanelBody;
    const SelectControl = components.SelectControl;

    blocks.registerBlockType('plan-apthow/widget', {
        title: '플랜앱트하우 위젯',
        icon: 'smartphone',
        category: 'widgets',

        keywords: [
            '플랜앱트하우',
            '플하',
            '알뜰폰',
            '요금제',
            '통신사',
            '무제한',
            'skt',
            'kt',
            'lgu+',
            'lgu',
            '요금제 위젯',
            '요금제 추천',
            '요금제 비교',
            '요금제 순위',
            '요금제 TOP',
            '요금제 랭킹',
            '데이터'
        ],

        attributes: {
            type: {
                type: 'string',
                default: 'lowest'
            },
            network: {
                type: 'string',
                default: 'all'
            },
            limit: {
                type: 'string',
                default: '5'
            },
            theme: {
                type: 'string',
                default: 'light'
            },
            width: {
                type: 'string',
                default: '100%'
            },
            height: {
                type: 'string',
                default: '380'
            }
        },

        edit: function (props) {
            const attrs = props.attributes;

            function updateAttr(name, value) {
                const newAttrs = {};
                newAttrs[name] = value;
                props.setAttributes(newAttrs);
            }

            const previewUrl =
                'https://plan.apthow.com/widget/lowest-price/?type=' +
                encodeURIComponent(attrs.type) +
                '&network=' +
                encodeURIComponent(attrs.network) +
                '&limit=' +
                encodeURIComponent(attrs.limit) +
                '&theme=' +
                encodeURIComponent(attrs.theme);

            return [
                el(
                    InspectorControls,
                    {},
                    el(
                        PanelBody,
                        {
                            title: '위젯 설정',
                            initialOpen: true
                        },

                        el(SelectControl, {
                            label: '위젯 종류',
                            value: attrs.type,
                            options: [
                                { label: '최저가 TOP', value: 'lowest' },
                                { label: '평생할인 TOP', value: 'lifetime' },
                                { label: '100원 이하 요금제 TOP', value: 'zero' },
                                { label: '데이터무제한 TOP', value: 'unlimited' },
                                { label: '10GB 이상 TOP', value: 'data_10gb' },
                                { label: '부모님 추천 TOP', value: 'parents' },
                                { label: '학생 추천 TOP', value: 'students' },
                                { label: '평생요금제 + QoS', value: 'lifetime_qos' }
                            ],
                            onChange: function (value) {
                                updateAttr('type', value);
                            }
                        }),

                        el(SelectControl, {
                            label: '망 선택',
                            value: attrs.network,
                            options: [
                                { label: '전체', value: 'all' },
                                { label: 'SKT망', value: 'skt' },
                                { label: 'KT망', value: 'kt' },
                                { label: 'LGU+망', value: 'lgu' }
                            ],
                            onChange: function (value) {
                                updateAttr('network', value);
                            }
                        }),

                        el(SelectControl, {
                            label: '표시 개수',
                            value: attrs.limit,
                            options: [
                                { label: '3개', value: '3' },
                                { label: '5개', value: '5' },
                                { label: '10개', value: '10' }
                            ],
                            onChange: function (value) {
                                updateAttr('limit', value);
                            }
                        }),

                        el(SelectControl, {
                            label: '테마',
                            value: attrs.theme,
                            options: [
                                { label: '라이트', value: 'light' },
                                { label: '다크', value: 'dark' }
                            ],
                            onChange: function (value) {
                                updateAttr('theme', value);
                            }
                        }),

                        el(SelectControl, {
                            label: '가로폭',
                            value: attrs.width,
                            options: [
                                { label: '반응형 100%', value: '100%' },
                                { label: '좁은형 320px', value: '320' },
                                { label: '모바일형 360px', value: '360' },
                                { label: '기본형 480px', value: '480' },
                                { label: '넓은형 640px', value: '640' }
                            ],
                            onChange: function (value) {
                                updateAttr('width', value);
                            }
                        }),

                        el(SelectControl, {
                            label: '세로높이',
                            value: attrs.height,
                            options: [
                                { label: '320px', value: '320' },
                                { label: '380px', value: '380' },
                                { label: '500px', value: '500' },
                                { label: '600px', value: '600' }
                            ],
                            onChange: function (value) {
                                updateAttr('height', value);
                            }
                        })
                    )
                ),

                el(
                    'div',
                    {
                        style: {
                            padding: '16px',
                            border: '1px solid #ddd',
                            borderRadius: '8px',
                            background: '#fff'
                        }
                    },
                    el('p', {}, '플랜앱트하우 위젯 미리보기'),
                    el('iframe', {
                        src: previewUrl,
                        width: attrs.width,
                        height: attrs.height,
                        style: {
                            border: '0',
                            borderRadius: '8px',
                            maxWidth: '100%'
                        },
                        loading: 'lazy',
                        title: '알뜰폰 요금제 위젯'
                    })
                )
            ];
        },

        save: function () {
            return null;
        }
    });

})(
    window.wp.blocks,
    window.wp.element,
    window.wp.blockEditor,
    window.wp.components
);