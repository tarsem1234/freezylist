<table class="table table-striped table-hover">
    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.avatar') }}</th>
        <td><img src="{{ $user->picture }}" class="user-profile-image image-respinsive" style="max-width: 200px;" /></td>
    </tr>
    <tr> 
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.name') }}</th>
        <td>{{ getFullName($user) }}</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.email') }}</th>
        <td>{{ $user->email }}</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.status') }}</th>
        <td>{!! $user->status_label !!}</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.confirmed') }}</th>
        <td>{!! $user->confirmed_label !!}</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.created_at') }}</th>
        <td>{{ $user->created_at }} ({{ $user->created_at->diffForHumans() }})</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.last_updated') }}</th>
        <td>{{ $user->updated_at }} ({{ $user->updated_at->diffForHumans() }})</td>
    </tr>
    
    <tr>
        <th>Phone No</th>
        <td>1234567890</td>
    </tr>
    
    <tr>
        <th>Address</th>
        <td>seller a partner address</td>
    </tr>
    
    <tr>
        <th>City</th>
        <td>Alpine</td>
    </tr>
    
     <tr>
        <th>County</th>
        <td>NA</td>
    </tr>
    
     <tr>
        <th>State</th>
        <td>Arizona</td>
    </tr>
    
     <tr>
        <th>Zip Code</th>
        <td>85920</td>
    </tr>
    
     <tr>
        <th>Interests</th>
        <td>buying,selling,renting,leasing,timesharerentals</td>
    </tr>
    
     <tr>
        <th>Share Profile:</th>
        <td>Yes</td>
    </tr>
    
     <tr>
        <th>Loan Status</th>
        <td>Not Approved</td>
    </tr>
    <tr>
        <th>Full Name</th>
        <td>Seller A partner <span style="color:#999;">(to be used in official documents/contracts)</span></td>  
    </tr>
    @if ($user->trashed())
        <tr>
            <th>{{ trans('labels.backend.access.users.tabs.content.overview.deleted_at') }}</th>
            <td>{{ $user->deleted_at }} ({{ $user->deleted_at->diffForHumans() }})</td>
        </tr>
    @endif
</table>