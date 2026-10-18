/****************************************
 * HTC - Custom js
 */

document.addEventListener('DOMContentLoaded', () => {

    /****************************************
     * Current year in footer copyright
     * Usage: <span class="current-year-footer">2022</span>
     */
    const currentYear = new Date().getFullYear();

    document.querySelectorAll('.current-year-footer').forEach((element) => {
        element.textContent = currentYear;
    });

    /****************************************
     * Remove # from "Scroll down" button URL
     */
    // document.querySelectorAll('.htc-scroll-down-button').forEach((button) => {
    //     button.addEventListener('click', () => {
    //         // Wait for the anchor jump, then clean the URL without reloading
    //         setTimeout(() => {
    //             history.replaceState(null, document.title, window.location.origin + window.location.pathname);
    //         }, 5);
    //     });
    // });
});
