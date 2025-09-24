<header class="header">
    <div class="container-nav d-flex justify-content-between align-items-center p-3">
        <h1>FAS.T DEV PROJECTS</h1>
        <div class="d-flex gap-2">
             @if(View::hasSection('pagetitle') && View::getSection('pagetitle') !=='Index')
                <a href="{{route('projects.index')}}" class="btn btn-outline-dark">Back</a>
            @endif
            <a href="{{route('projects.create')}}" class="btn btn-success">Create Project</a>
           
        </div>
        
</div>
</header>