 <div class="newsletter-pagination">
     <div class="newsletter-pagination-info">
         Showing
         <strong>{{ $newsletters->firstItem() ?? 0 }}</strong>
         to
         <strong>{{ $newsletters->lastItem() ?? 0 }}</strong>
         of
         <strong>{{ $newsletters->total() }}</strong>
         subscribers
     </div>

     <div> {{ $newsletters->links() }} </div>
 </div>
