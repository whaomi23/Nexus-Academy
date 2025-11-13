@props(['articulo', 'sections'])

<div class="mb-8">
    @if(!empty($articulo->contenido))
        <div class="max-w-none text-black [&_h1]:text-2xl [&_h1]:font-extrabold [&_h1]:leading-tight [&_h1]:mt-8 [&_h1]:mb-4 [&_h1]:text-black [&_h1]:border-b-2 [&_h1]:border-gray-800 [&_h1]:pb-2 [&_h1]:font-piala [&_h2]:text-xl [&_h2]:font-bold [&_h2]:leading-snug [&_h2]:mt-6 [&_h2]:mb-3 [&_h2]:text-black [&_h2]:border-l-4 [&_h2]:border-gray-800 [&_h2]:pl-4 [&_h2]:font-piala [&_h3]:text-lg [&_h3]:font-semibold [&_h3]:leading-normal [&_h3]:mt-5 [&_h3]:mb-2 [&_h3]:text-black [&_h3]:font-piala [&_h4]:text-base [&_h4]:font-semibold [&_h4]:leading-normal [&_h4]:mt-4 [&_h4]:mb-2 [&_h4]:text-black [&_h4]:font-piala [&_h5]:text-base [&_h5]:font-semibold [&_h5]:leading-relaxed [&_h5]:mt-3 [&_h5]:mb-2 [&_h5]:text-black [&_h5]:font-piala [&_h6]:text-sm [&_h6]:font-semibold [&_h6]:leading-relaxed [&_h6]:mt-3 [&_h6]:mb-2 [&_h6]:text-black [&_h6]:font-piala [&_p]:mb-4 [&_p]:leading-relaxed [&_p]:text-black [&_p]:text-justify [&_p]:font-gotham [&_strong]:font-bold [&_strong]:text-black [&_strong]:font-gotham [&_b]:font-bold [&_b]:text-black [&_b]:font-gotham [&_em]:italic [&_em]:text-gray-700 [&_em]:font-gotham [&_i]:italic [&_i]:text-gray-700 [&_i]:font-gotham [&_a]:text-blue-600 [&_a]:no-underline [&_a]:border-b [&_a]:border-transparent [&_a]:transition-all [&_a]:duration-300 hover:[&_a]:text-blue-800 hover:[&_a]:underline hover:[&_a]:border-blue-800 [&_a]:font-gotham [&_code]:text-red-600 [&_code]:bg-gray-100 [&_code]:px-2 [&_code]:py-1 [&_code]:rounded [&_code]:text-sm [&_code]:font-mono [&_code]:border [&_code]:border-gray-300 [&_pre]:bg-gray-100 [&_pre]:text-black [&_pre]:p-4 [&_pre]:rounded-lg [&_pre]:border [&_pre]:border-gray-300 [&_pre]:overflow-x-auto [&_pre]:my-4 [&_pre]:font-mono [&_pre]:text-sm [&_pre]:leading-relaxed [&_pre_code]:bg-transparent [&_pre_code]:p-0 [&_pre_code]:border-0 [&_pre_code]:text-inherit [&_blockquote]:border-l-4 [&_blockquote]:border-green-500 [&_blockquote]:text-gray-700 [&_blockquote]:bg-green-50 [&_blockquote]:rounded-lg [&_blockquote]:p-4 [&_blockquote]:my-4 [&_blockquote]:italic [&_blockquote]:relative [&_blockquote]:font-gotham [&_img]:max-w-full [&_img]:h-auto [&_img]:mx-auto [&_img]:block [&_img]:rounded-lg [&_img]:my-4 [&_img]:shadow-lg [&_img]:border [&_img]:border-gray-300 [&_figure]:my-4 [&_figure]:text-center [&_figure]:flex [&_figure]:flex-col [&_figure]:items-center [&_figcaption]:text-sm [&_figcaption]:text-gray-600 [&_figcaption]:mt-2 [&_figcaption]:italic [&_figcaption]:font-gotham [&_hr]:border-0 [&_hr]:h-0.5 [&_hr]:bg-gradient-to-r [&_hr]:from-transparent [&_hr]:via-gray-500 [&_hr]:to-transparent [&_hr]:my-8 [&_del]:text-gray-500 [&_del]:line-through [&_del]:font-gotham [&_s]:text-gray-500 [&_s]:line-through [&_s]:font-gotham [&_u]:text-yellow-600 [&_u]:underline [&_u]:font-gotham [&_mark]:bg-yellow-200 [&_mark]:text-black [&_mark]:px-1 [&_mark]:py-0.5 [&_mark]:rounded [&_mark]:font-gotham [&_sub]:text-xs [&_sub]:align-sub [&_sub]:text-gray-600 [&_sub]:font-gotham [&_sup]:text-xs [&_sup]:align-super [&_sup]:text-gray-600 [&_sup]:font-gotham [&_small]:text-sm [&_small]:text-gray-600 [&_small]:font-gotham [&_big]:text-lg [&_big]:text-black [&_big]:font-gotham [&_table]:w-full [&_table]:border-collapse [&_table]:border-spacing-0 [&_table]:my-8 [&_table]:bg-white [&_table]:text-black [&_table]:rounded-2xl [&_table]:overflow-hidden [&_table]:shadow-lg [&_table]:border [&_table]:border-gray-300 [&_th]:bg-gray-800 [&_th]:text-white [&_th]:font-bold [&_th]:py-5 [&_th]:px-6 [&_th]:text-left [&_th]:text-sm [&_th]:uppercase [&_th]:tracking-wide [&_th]:relative [&_th]:border-b-2 [&_th]:border-gray-800 [&_th:first-child]:rounded-tl-2xl [&_th:last-child]:rounded-tr-2xl [&_th]:font-piala [&_td]:py-4 [&_td]:px-6 [&_td]:border-b [&_td]:border-gray-200 [&_td]:text-black [&_td]:text-sm [&_td]:leading-relaxed [&_td]:transition-all [&_td]:duration-200 [&_td]:relative [&_td:last-child]:border-b-0 [&_td]:font-gotham [&_tr:last-child_td:first-child]:rounded-bl-2xl [&_tr:last-child_td:last-child]:rounded-br-2xl [&_tbody_tr:nth-child(even)]:bg-gray-50 [&_tbody_tr:hover]:bg-blue-50 [&_tbody_tr:hover]:transform [&_tbody_tr:hover]:-translate-y-0.5 [&_tbody_tr:hover]:shadow-lg [&_tbody_tr:hover]:shadow-blue-200 [&_tbody_tr:hover_td]:text-black [&_tbody_tr:hover_td]:text-shadow-sm [&_caption]:caption-bottom [&_caption]:text-gray-600 [&_caption]:text-xs [&_caption]:py-4 [&_caption]:px-6 [&_caption]:pt-2 [&_caption]:italic [&_caption]:text-center [&_caption]:opacity-80 [&_caption]:font-gotham [&_ul]:text-black [&_ul]:font-gotham [&_ol]:text-black [&_ol]:font-gotham [&_li]:text-base [&_li]:leading-relaxed [&_li]:mb-2 [&_li]:ml-6 [&_li]:pl-2 [&_li]:list-outside [&_li]:font-gotham [&_ul_ul]:list-disc [&_ul_ul]:mt-1 [&_ul_ul_ul]:list-square [&_ol_ol]:list-decimal [&_ol_ol_ol]:list-lower-roman [&_ul_li]:marker:text-gray-800 [&_ol_li]:marker:text-gray-800 [&_input]:bg-white [&_input]:text-black [&_input]:border [&_input]:border-gray-300 [&_input]:rounded [&_input]:px-3 [&_input]:py-2 [&_input]:text-sm [&_input]:font-gotham [&_textarea]:bg-white [&_textarea]:text-black [&_textarea]:border [&_textarea]:border-gray-300 [&_textarea]:rounded [&_textarea]:px-3 [&_textarea]:py-2 [&_textarea]:text-sm [&_textarea]:resize-y [&_textarea]:font-gotham [&_select]:bg-white [&_select]:text-black [&_select]:border [&_select]:border-gray-300 [&_select]:rounded [&_select]:px-3 [&_select]:py-2 [&_select]:text-sm [&_select]:font-gotham [&_button]:bg-blue-600 [&_button]:text-white [&_button]:border-0 [&_button]:rounded [&_button]:px-4 [&_button]:py-2 [&_button]:text-sm [&_button]:font-medium [&_button]:cursor-pointer [&_button]:transition-colors [&_button]:duration-200 hover:[&_button]:bg-blue-700 [&_button]:font-gotham [&_.divider]:h-px [&_.divider]:bg-gradient-to-r [&_.divider]:from-transparent [&_.divider]:via-gray-400 [&_.divider]:to-transparent [&_.divider]:my-8 [&_.divider]:border-0 [&_.text-left]:text-left [&_.text-center]:text-center [&_.text-right]:text-right [&_.text-justify]:text-justify [&_.text-primary]:text-blue-600 [&_.text-secondary]:text-gray-600 [&_.text-success]:text-green-600 [&_.text-warning]:text-yellow-600 [&_.text-danger]:text-red-600 [&_.text-info]:text-blue-600 [&_.bg-primary]:bg-blue-600 [&_.bg-primary]:text-white [&_.bg-primary]:px-2 [&_.bg-primary]:py-1 [&_.bg-primary]:rounded [&_.bg-secondary]:bg-gray-600 [&_.bg-secondary]:text-white [&_.bg-secondary]:px-2 [&_.bg-secondary]:py-1 [&_.bg-secondary]:rounded [&_.bg-success]:bg-green-600 [&_.bg-success]:text-white [&_.bg-success]:px-2 [&_.bg-success]:py-1 [&_.bg-success]:rounded [&_.bg-warning]:bg-yellow-600 [&_.bg-warning]:text-white [&_.bg-warning]:px-2 [&_.bg-warning]:py-1 [&_.bg-warning]:rounded [&_.bg-danger]:bg-red-600 [&_.bg-danger]:text-white [&_.bg-danger]:px-2 [&_.bg-danger]:py-1 [&_.bg-danger]:rounded [&_.border]:border [&_.border]:border-gray-300 [&_.border]:p-2 [&_.border]:rounded [&_.border-primary]:border [&_.border-primary]:border-blue-600 [&_.border-primary]:p-2 [&_.border-primary]:rounded [&_.p-1]:p-1 [&_.p-2]:p-2 [&_.p-3]:p-3 [&_.p-4]:p-4 [&_.m-1]:m-1 [&_.m-2]:m-2 [&_.m-3]:m-3 [&_.m-4]:m-4" id="article-content" style="font-family: 'Gotham', sans-serif;">
            {!! $articulo->contenido !!}
        </div>
    @endif
</div>

<!-- Secciones del contenido -->
@if(!empty($sections))
    @foreach($sections as $s)
        @php $secId = \Illuminate\Support\Str::slug($s['title'] ?? ('seccion-' . $loop->iteration)); @endphp
        <article id="{{ $secId }}" class="mb-12 ml-8">
            <h2 class="text-3xl font-bold text-black mb-6 border-b-2 border-gray-800 pb-3" style="font-family: 'Piala', sans-serif; font-style: italic;">
                {{ $s['title'] ?? 'Sección ' . $loop->iteration }}
            </h2>

            <!-- Imagen de la sección (debajo del título, antes del contenido) -->
            @php
                // Obtener imagen para esta sección específica
                $sectionImage = null;
                
                // 1) Intentar obtener imagen asignada por parseContenido
                if (isset($s['imagePath']) && !empty($s['imagePath'])) {
                    $sectionImage = $s['imagePath'];
                } elseif (isset($s['images']) && is_array($s['images']) && !empty($s['images'][0])) {
                    $sectionImage = $s['images'][0];
                }
                
                // 2) Si no hay imagen asignada, usar imagen por índice de las imágenes adicionales
                if (empty($sectionImage) && isset($articulo)) {
                    // Ya no hay imágenes adicionales, solo usar las de Summernote
                    $sectionImage = null;
                }
            @endphp
            
            @if(!empty($sectionImage))
                @php
                    // Generar URL correcta para la imagen
                    $imageUrl = \Illuminate\Support\Str::startsWith($sectionImage, ['http://', 'https://', '/'])
                        ? $sectionImage
                        : asset('storage/' . ltrim($sectionImage, '/'));
                @endphp
                <div class="relative mb-6">
                    <div class="relative w-full h-80 flex items-center justify-center p-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl border border-gray-300 shadow-xl">
                        <img src="{{ $imageUrl }}" 
                             alt="{{ $s['title'] ?? 'Imagen de sección' }}"
                             class="max-w-full max-h-full object-contain rounded-lg shadow-lg"
                             onerror="this.style.display='none'; this.parentElement.parentElement.style.display='none';">
                    </div>
                </div>
            @endif

            <!-- Contenido de la sección -->
            @if(!empty($s['bodyHtml']))
                <div class="prose prose-lg max-w-none prose-headings:text-black prose-headings:font-bold prose-h1:text-2xl prose-h2:text-xl prose-h3:text-lg prose-p:text-black prose-p:text-base prose-p:leading-relaxed prose-strong:text-black prose-strong:font-bold prose-a:text-blue-600 prose-a:no-underline hover:prose-a:underline prose-code:text-red-600 prose-code:bg-gray-100 prose-code:px-2 prose-code:py-1 prose-code:rounded prose-pre:bg-gray-100 prose-pre:border prose-pre:border-gray-300 prose-pre:rounded-2xl prose-blockquote:border-green-500 prose-blockquote:text-gray-700 prose-blockquote:bg-green-50 prose-blockquote:rounded-2xl prose-blockquote:p-4 prose-ul:text-black prose-ol:text-black prose-li:text-base prose-li:leading-relaxed prose-img:mx-auto prose-img:block prose-img:max-w-full prose-img:h-auto prose-img:rounded-lg prose-img:shadow-lg prose-img:border prose-img:border-gray-300 prose-img:my-4 prose-figure:flex prose-figure:flex-col prose-figure:items-center prose-figure:my-4 mb-8" style="font-family: 'Gotham', sans-serif;">
                    {!! $s['bodyHtml'] !!}
                </div>
            @endif
        </article>
    @endforeach
@endif
