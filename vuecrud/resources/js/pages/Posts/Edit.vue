<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head,Link,useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { watchEffect } from 'vue';
import { BButton, BContainer } from 'bootstrap-vue-next';
import 'bootstrap/dist/css/bootstrap.css';
import 'bootstrap-vue-next/dist/bootstrap-vue-next.css';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Posts Edit',
        href: '/posts/create',
    },
];
//posts is the object passed from the controller to the view
// const props = defineProps<{
//     post: object
//     }>();
//  const props = defineProps<{
//     post: {
//         title: string;
//         body: string;
//     }
//     }>();
//  const props = defineProps({
//     post: {
//         type: Object,
//         required: true,
//         default: () => ({ title: 'string', body: 'string' }),
//     },
//  });
 //console.log('Received post:', props.post); // Check browser console
//this is not working 
// const form = useForm({
//     title: 'props.post.title',
//     body: 'props.post.body',
// });
// this is working 
// One-liner that handles null props safely
// const form = useForm(() => ({
//   title: props.post?.title ?? '',
//   body: props.post?.body ?? '',
// }));
const props = defineProps({
  post: {
    type: Object,
    default: () => ({id:'', title: '', body: '' }), // Proper empty defaults
  },
});

// Initialize form with default empty values
const form = useForm({
  title: '',
  body: '',
});

// Reactively update form when props arrive
watchEffect(() => {
  if (props.post) {
    form.title = props.post.title;
    form.body = props.post.body;
  }
});
function submit(){
    form.put(route('posts.update',props.post.id), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
        onError: () => {
            console.log(form.errors);
        },
    });
}

</script>
<template>
    <Head title="Posts Edit" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container py-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Posts</h2>
                    <Link  class="btn btn-success btn-sm" href="/posts">
                        <i class="fas fa-plus me-1"></i> Back
                    </Link>
                </div>
                
                <div class="card-body">
                    <!-- <form @submit.prevent="form.post(route('posts.store'))" class="space-y-6"> -->
                     <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-2">
                        <Label for="title">Title:</Label>
                        <Input
                            id="title" name="title"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.title"
                            placeholder="your title"
                        />
                        <InputError class="mt-2" :message="form.errors.title" />
                    </div>
                    <div class="grid gap-2 mt-3">
                        <Label for="body">Body:</Label>
                        <textarea
                            id="body" name="body"
                            type="text"
                            class="mt-1 block w-full border border-input rounded-md h-15"
                            v-model="form.body"
                            placeholder="your contents"
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.body" />
                    </div>
                    <div class="flex items-center gap-4 mt-3">
                        <Button :disabled="form.processing">Update</Button>          
                    </div>
                    </form>
            </div>
        </div>
        </div>
    </AppLayout>
</template>
